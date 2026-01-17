<?php
require_once __DIR__ . "/../config/db.php";

class BadgeEngine {
    private $conn;
    private $user_id;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }

    public function checkAndAwardBadges() {
        // Fetch all badges
        $stmt = $this->conn->prepare("SELECT * FROM badges");
        $stmt->execute();
        $all_badges = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch user stats
        $stats = $this->getUserStats();

        foreach ($all_badges as $badge) {
            if ($this->hasBadge($badge['badge_id'])) {
                continue;
            }

            if ($this->checkCondition($badge, $stats)) {
                $this->awardBadge($badge);
            }
        }
    }

    public function getUserStats() {
        $stats = [];
        try {

        // Total Games
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM student_scores WHERE student_id = :uid");
        $stmt->execute([':uid' => $this->user_id]);
        $stats['games_count'] = $stmt->fetchColumn();

        // Subject Games (Join with games and subjects)
        $stmt = $this->conn->prepare("
            SELECT s.subject_name, COUNT(*) as count 
            FROM student_scores ss
            JOIN games g ON ss.game_id = g.game_id
            JOIN subjects s ON g.subject_id = s.subject_id
            WHERE ss.student_id = :uid
            GROUP BY s.subject_name
        ");
        $stmt->execute([':uid' => $this->user_id]);
        $stats['subject_games'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Points & Level (From Leaderboard/Progress)
        $stmt = $this->conn->prepare("SELECT total_points FROM leaderboard WHERE student_id = :uid");
        $stmt->execute([':uid' => $this->user_id]);
        $points = $stmt->fetchColumn() ?: 0;
        $stats['points'] = $points;
        $stats['level'] = floor($points / 100) + 1;

        // Perfect Scores (Score is equal to or greater than the game's max_score)
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) 
            FROM student_scores ss
            JOIN games g ON ss.game_id = g.game_id
            WHERE ss.student_id = :uid AND ss.score >= g.max_score
        ");
        $stmt->execute([':uid' => $this->user_id]);
        $stats['perfect_score'] = $stmt->fetchColumn();

        // Time based (Last game time)
        $stmt = $this->conn->prepare("SELECT created_at FROM student_scores WHERE student_id = :uid ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([':uid' => $this->user_id]);
        $last_game = $stmt->fetchColumn();
        if ($last_game) {
            $hour = (int)date('H', strtotime($last_game));
            $stats['last_hour'] = $hour;
        }
        
        // Last game duration
        $stmt = $this->conn->prepare("SELECT duration FROM student_scores WHERE student_id = :uid ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([':uid' => $this->user_id]);
        $last_duration = $stmt->fetchColumn();
        $stats['last_duration'] = $last_duration ? $last_duration : 9999;

        // Badge Count
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM student_badges WHERE user_id = :uid");
        $stmt->execute([':uid' => $this->user_id]);
        $stats['badge_count'] = $stmt->fetchColumn();

        // Subject Variety
        $stmt = $this->conn->prepare("
            SELECT COUNT(DISTINCT g.subject_id) 
            FROM student_scores ss
            JOIN games g ON ss.game_id = g.game_id
            WHERE ss.student_id = :uid
        ");
        $stmt->execute([':uid' => $this->user_id]);
        $stats['subject_variety'] = $stmt->fetchColumn();

        // Weekend Play (based on last game)
        if (!empty($last_game)) {
            $day_of_week = (int)date('N', strtotime($last_game)); // 1 (Mon) to 7 (Sun)
            $stats['is_weekend'] = ($day_of_week >= 6);
        }

        // Streak Calculation
        $stmt = $this->conn->prepare("SELECT DISTINCT DATE(created_at) as play_date FROM student_scores WHERE student_id = :uid ORDER BY play_date DESC");
        $stmt->execute([':uid' => $this->user_id]);
        $play_dates = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $streak = 0;
        if (!empty($play_dates)) {
            $today = new DateTime();
            $lastPlayDate = new DateTime($play_dates[0]);
            
            if ($today->diff($lastPlayDate)->days <= 1) {
                $streak = 1;
                for ($i = 0; $i < count($play_dates) - 1; $i++) {
                    $currentDate = new DateTime($play_dates[$i]);
                    $previousDate = new DateTime($play_dates[$i + 1]);
                    if ($currentDate->diff($previousDate)->days == 1) $streak++; else break;
                }
            }
        }
        $stats['streak'] = $streak;

        return $stats;
        } catch (PDOException $e) {
            // Handle 'Column not found' (1054) or 'Table not found' (42S02)
            if ($e->getCode() == '42S22' || strpos($e->getMessage(), '1054') !== false || $e->getCode() == '42S02') {
                echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>";
                echo "<h1>⚠️ Setup Required</h1>";
                echo "<p>The database schema is outdated (Missing column: <code>max_score</code>).</p>";
                echo "<p><a href='../setup.php' style='background:#6a11cb; color:white; padding:12px 24px; text-decoration:none; border-radius:5px;'>Click to Run Repair Script</a></p>";
                echo "</div>";
                exit;
            }
            throw $e;
        }
    }

    private function checkCondition($badge, $stats) {
        $type = $badge['condition_type'];
        $val = $badge['condition_value'];

        switch ($type) {
            case 'games_count':
                return $stats['games_count'] >= (int)$val;
            
            case 'subject_games':
                list($req_count, $subject) = explode(':', $val);
                return isset($stats['subject_games'][$subject]) && $stats['subject_games'][$subject] >= (int)$req_count;

            case 'points':
                return $stats['points'] >= (int)$val;

            case 'level':
                return $stats['level'] >= (int)$val;

            case 'perfect_score':
                return $stats['perfect_score'] >= (int)$val;

            // Note: 'time_early', 'time_late', 'speed_demon' rely on the *current* action context
            // usually passed via getUserStats or checked immediately after a game.
            // For this implementation, we check against the *last* game played.

            case 'time_early':
                return isset($stats['last_hour']) && $stats['last_hour'] < 8; // Before 8 AM

            case 'time_late':
                return isset($stats['last_hour']) && $stats['last_hour'] >= 20; // After 8 PM
            
            case 'speed_demon':
                return isset($stats['last_duration']) && $stats['last_duration'] > 0 && $stats['last_duration'] < (int)$val;

            case 'streak':
                return $stats['streak'] >= (int)$val;

            case 'weekend_play':
                return isset($stats['is_weekend']) && $stats['is_weekend'];

            case 'badge_count':
                return $stats['badge_count'] >= (int)$val;

            case 'subject_variety':
                return $stats['subject_variety'] >= (int)$val;

            default:
                return false;
        }
    }

    private function hasBadge($badge_id) {
        $stmt = $this->conn->prepare("SELECT 1 FROM student_badges WHERE user_id = :uid AND badge_id = :bid");
        $stmt->execute([':uid' => $this->user_id, ':bid' => $badge_id]);
        return $stmt->fetchColumn();
    }

    private function awardBadge($badge) {
        // Insert into student_badges
        $stmt = $this->conn->prepare("INSERT INTO student_badges (user_id, badge_id) VALUES (:uid, :bid)");
        $stmt->execute([':uid' => $this->user_id, ':bid' => $badge['badge_id']]);

        // Award points if any
        if (!empty($badge['points_reward']) && $badge['points_reward'] > 0) {
            $stmt = $this->conn->prepare("UPDATE leaderboard SET total_points = total_points + :p WHERE student_id = :uid");
            $stmt->execute([':p' => $badge['points_reward'], ':uid' => $this->user_id]);
            
            // If leaderboard entry doesn't exist
            if ($stmt->rowCount() == 0) {
                $stmt = $this->conn->prepare("INSERT INTO leaderboard (student_id, total_points) VALUES (:uid, :p)");
                $stmt->execute([':uid' => $this->user_id, ':p' => $badge['points_reward']]);
            }
        }
    }
}
?>