<?php
function getLevel($points) {
    if ($points >= 100) return "Champion";
    if ($points >= 50) return "Learner";
    return "Beginner";
}
