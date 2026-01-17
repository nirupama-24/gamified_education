function runEngine() {
    const character = document.getElementById("character").value;
    const emotion = document.getElementById("emotion").value;
    const setting = document.getElementById("setting").value;
    const action = document.getElementById("action").value;

    let sentence = `The ${character} feels ${emotion} in the ${setting} and ${action}.`;
    document.getElementById("storyOutput").innerText = sentence;

    // Simple story stability simulation
    let stabilityScore = 0;

    if (emotion === "happy") stabilityScore += 2;
    if (action === "helps") stabilityScore += 2;
    if (setting === "school" && emotion === "angry") stabilityScore -= 1;
    if (setting === "forest" && action === "runs") stabilityScore += 1;

    let stabilityText = "⚖️ Balanced Story";

    if (stabilityScore >= 3) {
        stabilityText = "🌟 Very Stable Story World!";
    } else if (stabilityScore <= 0) {
        stabilityText = "⚠️ Unstable Story – Try adjusting!";
    }

    document.getElementById("stability").innerText =
        "Story Stability: " + stabilityText;
}
