const rounds = [
    [
        { emoji: "🐘", group: "mammal" },
        { emoji: "🦁", group: "mammal" },
        { emoji: "🐦", group: "bird" },
        { emoji: "🦅", group: "bird" },
        { emoji: "🐟", group: "fish" },
        { emoji: "🐢", group: "reptile" }
    ],
    [
        { emoji: "🐶", group: "mammal" },
        { emoji: "🐱", group: "mammal" },
        { emoji: "🦜", group: "bird" },
        { emoji: "🐧", group: "bird" },
        { emoji: "🦈", group: "fish" },
        { emoji: "🦎", group: "reptile" }
    ],
    [
        { emoji: "🐴", group: "mammal" },
        { emoji: "🐮", group: "mammal" },
        { emoji: "🐓", group: "bird" },
        { emoji: "🦉", group: "bird" },
        { emoji: "🐠", group: "fish" },
        { emoji: "🐍", group: "reptile" }
    ]
     // ROUND 4
    [
        { emoji: "🐼", group: "mammal" },
        { emoji: "🐯", group: "mammal" },
        { emoji: "🦢", group: "bird" },
        { emoji: "🦩", group: "bird" },
        { emoji: "🐡", group: "fish" },
        { emoji: "🦖", group: "reptile" }
    ],

    // ROUND 5
    [
        { emoji: "🐵", group: "mammal" },
        { emoji: "🦓", group: "mammal" },
        { emoji: "🦚", group: "bird" },
        { emoji: "🐤", group: "bird" },
        { emoji: "🐬", group: "fish" },
        { emoji: "🐊", group: "reptile" }
    ],

    // ROUND 6
    [
        { emoji: "🐰", group: "mammal" },
        { emoji: "🦒", group: "mammal" },
        { emoji: "🦆", group: "bird" },
        { emoji: "🐦", group: "bird" },
        { emoji: "🐳", group: "fish" },
        { emoji: "🦎", group: "reptile" }
    ],

    // ROUND 7
    [
        { emoji: "🐷", group: "mammal" },
        { emoji: "🐻", group: "mammal" },
        { emoji: "🦅", group: "bird" },
        { emoji: "🦜", group: "bird" },
        { emoji: "🐟", group: "fish" },
        { emoji: "🐢", group: "reptile" }
    ],

    // ROUND 8
    [
        { emoji: "🐸", group: "reptile" },
        { emoji: "🐍", group: "reptile" },
        { emoji: "🐔", group: "bird" },
        { emoji: "🦉", group: "bird" },
        { emoji: "🐋", group: "fish" },
        { emoji: "🐮", group: "mammal" }
    ]
];

let currentRound = 0;

const animalsDiv = document.getElementById("animals");
const feedback = document.getElementById("feedback");
const nextBtn = document.getElementById("nextBtn");

/* Load round */
function loadRound() {
    animalsDiv.innerHTML = "";
    feedback.textContent = "";

    document.querySelectorAll(".drop-zone").forEach(zone => {
        zone.innerHTML = zone.dataset.group.charAt(0).toUpperCase() + zone.dataset.group.slice(1);
    });

    rounds[currentRound].forEach((item, index) => {
        const animal = document.createElement("div");
        animal.className = "animal";
        animal.textContent = item.emoji;
        animal.draggable = true;
        animal.dataset.group = item.group;
        animal.id = "animal-" + index;

        /* 🔑 Proper drag start */
        animal.addEventListener("dragstart", e => {
            e.dataTransfer.setData("text/plain", animal.id);
        });

        animalsDiv.appendChild(animal);
    });
}

/* Drop zones */
document.querySelectorAll(".drop-zone").forEach(zone => {

    zone.addEventListener("dragover", e => {
        e.preventDefault();
        zone.classList.add("hover");
    });

    zone.addEventListener("dragleave", () => {
        zone.classList.remove("hover");
    });

    zone.addEventListener("drop", e => {
        e.preventDefault();
        zone.classList.remove("hover");

        const animalId = e.dataTransfer.getData("text/plain");
        const animal = document.getElementById(animalId);

        if (!animal) return;

        if (animal.dataset.group === zone.dataset.group) {
            zone.appendChild(animal);
            feedback.innerHTML = "✅ Correct!";
            feedback.style.color = "green";
        } else {
            feedback.innerHTML = "❌ Try again!";
            feedback.style.color = "red";
        }
    });
});

/* Next round */
nextBtn.addEventListener("click", () => {
    currentRound++;
    if (currentRound >= rounds.length) currentRound = 0;
    loadRound();
});

loadRound();
