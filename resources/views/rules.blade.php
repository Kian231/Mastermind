<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mastermind Game Rules</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            margin: 0;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            text-align: center;
        }
        h1 {
            color: #333;
        }
        h2 {
            color: #555;
        }
        p {
            color: #666;
            line-height: 1.6;
        }
        .button {
            background-color: #ffffff;
            border: 2px solid #ccc;
            color: #1a202c;
            text-decoration: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            margin: 10px;
            height: 100%;
        }
    </style>
</head>
<body>
<div>
    <a class="button" href="welcome">Go Back</a>
</div>
<div class="container">
    <h1>Mastermind Game Rules</h1>
    <h2>Objective</h2>
    <p>You are the codebreaker and must guess the secret code chosen by the computer. The code consists of four colored pegs.</p>
    <h2>How to Play</h2>
    <p>1. The computer selects a hidden code.</p>
    <p>2. You make a guess by placing four colored pegs.</p>
    <p>3. The computer gives feedback:</p>
    <p>- <span style="color: green">Green Peg:</span> Correct color & position.</p>
    <p>- <span style="color: orange">Yellow Peg:</span> Correct color, wrong position.</p>
    <p>- No pegs: The color is not in the code.</p>
    <p>4. Use the feedback to refine your guesses.</p>
    <p>5. Continue until you guess the code or run out of attempts.</p>
    <h2>Winning & Strategy</h2>
    <p>Win: Guess the exact code.</p>
    <p>Lose: Fail to crack the code within the given attempts.</p>
    <p>Tips: Start with varied colors, analyze feedback, and adjust methodically.</p>
    <h2>Can you crack the code?</h2>
</div>
</body>
</html>
