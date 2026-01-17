const questions = [
    {
        text: "I have a one in the ones place. I am greater than 16 but less than 29.",
        answer: 21
    },
    {
        text: "I have a zero in the ones place. I am greater than 30 but less than 50.",
        answer: 40
    },
    {
        text: "I am an even number. I am greater than 10 but less than 20.",
        answer: 14
    },
    {
        text: "I have a five in the ones place. I am greater than 25 but less than 40.",
        answer: 35
    },
    {
        text: "I am an odd number. I am between 60 and 70.",
        answer: 63
    }
];

let currentIndex = 0;

const questionEl = document.getElementById("question");
const answerInput = document.getElementById("answer");
const feedback = document.getElementById("feedback");
const submitBtn = document.getElementById("submitBtn");
const nextBtn = document.getElementById("nextBtn");

function loadQuestion() {
    const q = questions[currentIndex];
    questionEl.innerHTML = q.text.replaceAll(".", ".<br>");
    answerInput.value = "";
    feedback.textContent = "";
}

submitBtn.onclick = () => {
    const userAnswer = Number(answerInput.value);
    const correctAnswer = questions[currentIndex].answer;

    if (!answerInput.value) {
        feedback.textContent = "⚠️ Please enter a number!";
        feedback.style.color = "orange";
        return;
    }

    if (userAnswer === correctAnswer) {
        feedback.textContent = "✅ Correct!";
        feedback.style.color = "green";
    } else {
        feedback.textContent = `❌ Try Again! Correct answer is ${correctAnswer}`;
        feedback.style.color = "red";
    }
};

nextBtn.onclick = () => {
    currentIndex++;
    if (currentIndex >= questions.length) {
        currentIndex = 0;
    }
    loadQuestion();
};

loadQuestion();
