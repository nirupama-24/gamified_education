const stories = [
    [
        "She put on her shoes.",
        "She went outside.",
        "She played in the park.",
        "She came back home."
    ],
    [
        "The boy woke up early.",
        "He brushed his teeth.",
        "He ate his breakfast.",
        "He went to school."
    ],
    [
        "It started to rain.",
        "People opened umbrellas.",
        "The roads became wet.",
        "The rain stopped."
    ]
];

let currentStory = 0;
const list = document.getElementById("sentenceList");
const feedback = document.getElementById("feedback");

function shuffle(array) {
    return [...array].sort(() => Math.random() - 0.5);
}

function loadStory() {
    list.innerHTML = "";
    feedback.textContent = "";

    const shuffled = shuffle(stories[currentStory]);

    shuffled.forEach(sentence => {
        const li = document.createElement("li");
        li.textContent = sentence;
        li.draggable = true;

        li.addEventListener("dragstart", () => li.classList.add("dragging"));
        li.addEventListener("dragend", () => li.classList.remove("dragging"));

        list.appendChild(li);
    });
}

list.addEventListener("dragover", e => {
    e.preventDefault();
    const dragging = document.querySelector(".dragging");
    const afterElement = getDragAfterElement(list, e.clientY);
    if (afterElement == null) {
        list.appendChild(dragging);
    } else {
        list.insertBefore(dragging, afterElement);
    }
});

function getDragAfterElement(container, y) {
    const elements = [...container.querySelectorAll("li:not(.dragging)")];
    return elements.reduce((closest, child) => {
        const box = child.getBoundingClientRect();
        const offset = y - box.top - box.height / 2;
        if (offset < 0 && offset > closest.offset) {
            return { offset, element: child };
        }
        return closest;
    }, { offset: Number.NEGATIVE_INFINITY }).element;
}

document.getElementById("checkBtn").onclick = () => {
    const currentOrder = [...list.children].map(li => li.textContent);
    const correctOrder = stories[currentStory];

    if (JSON.stringify(currentOrder) === JSON.stringify(correctOrder)) {
        feedback.textContent = "✅ Correct Order!";
        feedback.style.color = "green";
    } else {
        feedback.textContent = "❌ Try Again!";
        feedback.style.color = "red";
    }
};

document.getElementById("nextBtn").onclick = () => {
    currentStory++;
    if (currentStory >= stories.length) currentStory = 0;
    loadStory();
};

loadStory();
