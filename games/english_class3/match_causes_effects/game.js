let currentRound = 0;
let selectedCause = null;

const feedback = document.getElementById("feedback");
const causesContainer = document.getElementById("causes");
const effectsContainer = document.getElementById("effects");
const nextBtn = document.getElementById("nextBtn");

/* ================== ROUNDS DATA ================== */
const rounds = [
    {
        causes: [
            { id: 1, text: "It rained heavily" },
            { id: 2, text: "The boy did not study" },
            { id: 3, text: "She watered the plants" }
        ],
        effects: [
            { id: 3, text: "The plants grew well" },
            { id: 1, text: "The road was flooded" },
            { id: 2, text: "He failed the test" }
        ]
    },
    {
        causes: [
            { id: 1, text: "The sun was very hot" },
            { id: 2, text: "She forgot her umbrella" },
            { id: 3, text: "He practiced daily" }
        ],
        effects: [
            { id: 2, text: "She got wet in the rain" },
            { id: 1, text: "People felt very thirsty" },
            { id: 3, text: "He won the competition" }
        ]
    },
    {
        causes: [
            { id: 1, text: "The glass fell down" },
            { id: 2, text: "The dog was hungry" },
            { id: 3, text: "She slept late at night" }
        ],
        effects: [
            { id: 3, text: "She felt sleepy in class" },
            { id: 1, text: "The glass broke" },
            { id: 2, text: "It searched for food" }
        ]
    },
    {
        causes: [
            { id: 1, text: "He brushed his teeth daily" },
            { id: 2, text: "The plants got no water" },
            { id: 3, text: "She ran very fast" }
        ],
        effects: [
            { id: 1, text: "His teeth stayed healthy" },
            { id: 3, text: "She won the race" },
            { id: 2, text: "The plants dried up" }
        ]
    },
    {
        causes: [
            { id: 1, text: "The road was slippery" },
            { id: 2, text: "He ate too much junk food" },
            { id: 3, text: "She helped her friend" }
        ],
        effects: [
            { id: 2, text: "He fell sick" },
            { id: 1, text: "The car skidded" },
            { id: 3, text: "Her friend felt happy" }
        ]
    },
    {
        causes: [
            { id: 1, text: "The alarm rang early" },
            { id: 2, text: "The cat chased the mouse" },
            { id: 3, text: "He saved money" }
        ],
        effects: [
            { id: 1, text: "She woke up on time" },
            { id: 3, text: "He bought a new toy" },
            { id: 2, text: "The mouse ran away" }
        ]
    }
];

/* ================== LOAD ROUND ================== */
function loadRound() {
    causesContainer.innerHTML = "";
    effectsContainer.innerHTML = "";
    feedback.textContent = "";
    selectedCause = null;

    const round = rounds[currentRound];

    round.causes.forEach(cause => {
        const div = document.createElement("div");
        div.className = "item cause";
        div.textContent = cause.text;
        div.dataset.id = cause.id;

        div.onclick = () => {
            document.querySelectorAll(".cause").forEach(c =>
                c.classList.remove("selected")
            );
            div.classList.add("selected");
            selectedCause = div;
        };

        causesContainer.appendChild(div);
    });

    round.effects.forEach(effect => {
        const div = document.createElement("div");
        div.className = "item effect";
        div.textContent = effect.text;
        div.dataset.id = effect.id;

        div.onclick = () => {
            if (!selectedCause) return;

            if (selectedCause.dataset.id === div.dataset.id) {
                selectedCause.classList.add("correct");
                div.classList.add("correct");
                feedback.textContent = "✅ Correct match!";
                feedback.style.color = "green";
            } else {
                feedback.textContent = "❌ Try again!";
                feedback.style.color = "red";
            }

            selectedCause.classList.remove("selected");
            selectedCause = null;
        };

        effectsContainer.appendChild(div);
    });
}

/* ================== NEXT BUTTON ================== */
nextBtn.onclick = () => {
    currentRound++;
    if (currentRound >= rounds.length) {
        currentRound = 0;
    }
    loadRound();
};

/* ================== START GAME ================== */
loadRound();
