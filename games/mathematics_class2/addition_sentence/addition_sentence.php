<div class="game-box">
    <h1>➕ Write the Addition Sentence</h1>

    <p class="instruction">
        Count the blocks and write the answer<br>
        (Example: 5 + 3 = 8)
    </p>

    <div id="problem" class="problem">
        <span id="num1">0</span>
        <span class="plus">+</span>
        <span id="num2">0</span>
    </div>

    <input type="text" id="answer" placeholder="Enter answer">

    <div class="buttons">
        <button onclick="checkAnswer()">Submit</button>
        <button class="next-btn" onclick="nextQuestion()">Next</button>
    </div>

    <div id="feedback"></div>
</div>
