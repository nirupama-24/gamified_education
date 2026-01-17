<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Story Engine Lab</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🧪 Story Engine Lab</h1>
    <p class="instruction">
        Adjust the story machine to keep the story world stable!
    </p>

    <div class="controls">

        <div class="control">
            <label>Character</label>
            <select id="character">
                <option value="boy">A Boy</option>
                <option value="girl">A Girl</option>
                <option value="cat">A Cat</option>
            </select>
        </div>

        <div class="control">
            <label>Emotion</label>
            <select id="emotion">
                <option value="happy">Happy</option>
                <option value="sad">Sad</option>
                <option value="angry">Angry</option>
            </select>
        </div>

        <div class="control">
            <label>Setting</label>
            <select id="setting">
                <option value="park">Park</option>
                <option value="school">School</option>
                <option value="forest">Forest</option>
            </select>
        </div>

        <div class="control">
            <label>Action</label>
            <select id="action">
                <option value="play">Plays</option>
                <option value="runs">Runs</option>
                <option value="helps">Helps others</option>
            </select>
        </div>

    </div>

    <button onclick="runEngine()">⚙️ Run Story Engine</button>

    <div class="story-output" id="storyOutput">
        The story will appear here...
    </div>

    <div class="stability" id="stability">
        Story Stability: ⚖️ Unknown
    </div>

</div>

<script src="game.js"></script>
</body>
</html>
