let currentTarget = 0;
let numbers = { a: 0, b: 0, c: 0 };
let ops = { op1: '+', op2: '-' };

const operators = ['+', '-', '*'];

function getRandomInt(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function generateRound() {
    // Generate small numbers to keep math simple
    numbers.a = getRandomInt(1, 10);
    numbers.b = getRandomInt(1, 10);
    numbers.c = getRandomInt(1, 10);
    
    ops.op1 = operators[getRandomInt(0, 2)];
    ops.op2 = operators[getRandomInt(0, 2)];

    // Update UI
    document.getElementById('expr-a').innerText = numbers.a;
    document.getElementById('expr-b').innerText = numbers.b;
    document.getElementById('expr-c').innerText = numbers.c;
    document.getElementById('op1').innerText = ops.op1;
    document.getElementById('op2').innerText = ops.op2;

    // Calculate possible results
    const results = calculateAll(numbers.a, numbers.b, numbers.c, ops.op1, ops.op2);
    
    // Pick a random valid result as the target
    const keys = Object.keys(results);
    const randomKey = keys[getRandomInt(0, keys.length - 1)];
    currentTarget = results[randomKey];

    document.getElementById('target').innerHTML = `Target Result: <span>${currentTarget}</span>`;
    document.getElementById('feedback').innerText = "";
    document.getElementById('feedback').className = "";
    
    // Store correct answer key for validation (optional, or just re-calc)
    document.body.dataset.correctKey = randomKey;

    // Update buttons to show actual numbers
    updateButtons();
}

function calculate(a, b, op) {
    switch(op) {
        case '+': return a + b;
        case '-': return a - b;
        case '*': return a * b;
    }
    return 0;
}

function calculateAll(a, b, c, op1, op2) {
    let res = {};
    
    // 1. No parentheses (Standard Order of Operations)
    // If op2 is * and op1 is +/-, op2 goes first. Otherwise left-to-right.
    let valNone;
    if ((op2 === '*') && (op1 === '+' || op1 === '-')) {
        valNone = calculate(a, calculate(b, c, op2), op1);
    } else {
        valNone = calculate(calculate(a, b, op1), c, op2);
    }
    res['none'] = valNone;

    // 2. (a op1 b) op2 c
    res['ab'] = calculate(calculate(a, b, op1), c, op2);

    // 3. a op1 (b op2 c)
    res['bc'] = calculate(a, calculate(b, c, op2), op1);

    return res;
}

function updateButtons() {
    const { a, b, c } = numbers;
    const { op1, op2 } = ops;

    document.querySelectorAll('.paren-btn').forEach(btn => {
        const choice = btn.getAttribute('data-choice');
        let text = "";
        
        if (choice === 'none') text = `${a} ${op1} ${b} ${op2} ${c}`;
        else if (choice === 'ab') text = `(${a} ${op1} ${b}) ${op2} ${c}`;
        else if (choice === 'bc') text = `${a} ${op1} (${b} ${op2} ${c})`;
        else if (choice === 'abc') text = `((${a} ${op1} ${b}) ${op2} ${c})`;
        else if (choice === 'a_bc') text = `${a} ${op1} (${b} ${op2} ${c})`; // simplified visual
        
        // Keep the original logic mapping but show helpful text
        btn.innerText = text;
    });
}

document.querySelectorAll('.paren-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
        // Use 'btn' directly to avoid issues if clicking child elements
        const choice = btn.getAttribute('data-choice');
        checkAnswer(choice);
    });
});

function checkAnswer(choice) {
    const { a, b, c } = numbers;
    const { op1, op2 } = ops;
    const results = calculateAll(a, b, c, op1, op2);
    
    // Map complex keys to simple logic if needed, but for now:
    // 'abc' and 'a_bc' are just visual representations of 'ab' and 'bc' logic usually
    // For this simple game, we map:
    // 'abc' -> ((a b) c) -> same as 'ab'
    // 'a_bc' -> (a (b c)) -> same as 'bc'
    
    let val = 0;
    if (choice === 'abc') val = results['ab'];
    else if (choice === 'a_bc') val = results['bc'];
    else val = results[choice];

    const feedback = document.getElementById('feedback');
    
    if (val === currentTarget) {
        feedback.innerText = "Correct! 🎉";
        feedback.className = "correct";
        setTimeout(generateRound, 1500);
    } else {
        feedback.innerText = `Incorrect. That equals ${val}. Try again!`;
        feedback.className = "wrong";
    }
}

document.getElementById('nextBtn').addEventListener('click', generateRound);

// Start
generateRound();