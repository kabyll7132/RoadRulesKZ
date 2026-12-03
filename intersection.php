<?php
require 'includes/header.php';

$scenarios = [
    [
        'title' => 'Тең дәрежелі жолдар',
        'description' => 'Екі көлік реттелмейтін, тең дәрежелі жолдардың қиылысына келді.',
        'question' => 'Қай көлік бірінші өтуі керек?',
        'answers' => [
            'left' => 'Сол жақтағы көлік',
            'right' => 'Оң жақтағы көлік',
            'both' => 'Екеуі бір уақытта'
        ],
        'correct' => 'right',
        'explanation' => 'Тең дәрежелі жолдардың қиылысында жүргізуші оң жақтан жақындаған көлікке жол береді.'
    ],
    [
        'title' => 'Басты жол',
        'description' => 'Бір көлік басты жолмен, екіншісі қосалқы жолмен келе жатыр.',
        'question' => 'Кім бірінші өтуі керек?',
        'answers' => [
            'left' => 'Қосалқы жолдағы көлік',
            'right' => 'Басты жолдағы көлік',
            'both' => 'Екеуі бір уақытта'
        ],
        'correct' => 'right',
        'explanation' => 'Басты жолмен келе жатқан көлік қосалқы жолдан келе жатқан көлікке қарағанда басымдыққа ие.'
    ],
    [
        'title' => 'Жаяу жүргінші өткелі',
        'description' => 'Көлік жаяу жүргінші өткеліне жақындап келеді. Өткелде адам бар.',
        'question' => 'Жүргізуші не істеуі керек?',
        'answers' => [
            'left' => 'Жылдамдықты арттыру',
            'right' => 'Жаяу жүргіншіге жол беру',
            'both' => 'Сигнал беру'
        ],
        'correct' => 'right',
        'explanation' => 'Реттелмейтін жаяу жүргінші өткелінде жүргізуші өткелден өтіп келе жатқан жаяу жүргіншіге жол беруге міндетті.'
    ],
    [
        'title' => 'Бағдаршам сигналы',
        'description' => 'Көлік бағдаршамның қызыл сигналына жақындады.',
        'question' => 'Жүргізуші қалай әрекет етуі керек?',
        'answers' => [
            'left' => 'Жүруді жалғастыру',
            'right' => 'Тоқтау',
            'both' => 'Жылдамдықты арттыру'
        ],
        'correct' => 'right',
        'explanation' => 'Қызыл сигнал қозғалысқа тыйым салады. Жүргізуші тоқтау сызығының алдында тоқтауы керек.'
    ],
    [
        'title' => 'Солға бұрылу',
        'description' => 'Жүргізуші солға бұрылмақ. Қарсы бағыттан көлік тура жүріп келеді.',
        'question' => 'Кімге жол беру керек?',
        'answers' => [
            'left' => 'Қарсы келе жатқан көлікке',
            'right' => 'Бұрылып жатқан көлікке',
            'both' => 'Екеуі бір уақытта'
        ],
        'correct' => 'left',
        'explanation' => 'Тиісті басымдық беретін сигналдар немесе белгілер болмаса, солға бұрылған жүргізуші қарсы бағыттан тура келе жатқан көлікке жол береді.'
    ]
];
?>

<style>
.intersection-page {
    max-width: 1200px;
    margin: auto;
}
.intersection-hero {
    position: relative;
    overflow: hidden;
    padding: 38px;
    border-radius: 26px;
    background: linear-gradient(120deg,#111b29,#263c53);
    color: white;
    border: 1px solid rgba(215,179,108,.3);
    box-shadow: 0 20px 45px rgba(17,27,41,.14);
    margin-bottom: 28px;
}
.intersection-hero h1 {
    color: #f8f5ef;
    font-size: clamp(28px,4vw,42px);
    margin: 12px 0;
}
.intersection-hero p {
    color: #cbd3dd;
    max-width: 650px;
    line-height: 1.7;
}
.intersection-label {
    color: #e2c27e;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}
.intersection-stats {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 15px;
    margin-bottom: 25px;
}
.intersection-stat {
    background: white;
    padding: 20px;
    border-radius: 17px;
    border: 1px solid #e8e2d8;
    box-shadow: 0 8px 24px rgba(0,0,0,.04);
}
.intersection-stat strong {
    display: block;
    font-size: 27px;
    color: #a77a37;
}
.intersection-stat span {
    color: #818894;
    font-size: 13px;
}
.intersection-box {
    background: white;
    padding: 27px;
    border: 1px solid #e8e2d8;
    border-radius: 22px;
    box-shadow: 0 12px 32px rgba(0,0,0,.05);
}
.intersection-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}
.intersection-top h2 {
    margin: 0;
    color: #17202b;
}
.intersection-number {
    background: #f7f0e3;
    color: #936c34;
    padding: 9px 14px;
    border-radius: 10px;
    font-weight: 800;
    font-size: 13px;
}
.road-scene {
    height: 310px;
    position: relative;
    overflow: hidden;
    border-radius: 17px;
    background: #e9efe9;
    margin: 20px 0;
}
.road-horizontal {
    position: absolute;
    width: 100%;
    height: 112px;
    top: 99px;
    left: 0;
    background: #39424d;
}
.road-vertical {
    position: absolute;
    width: 112px;
    height: 100%;
    left: calc(50% - 56px);
    top: 0;
    background: #39424d;
}
.road-line-horizontal {
    position: absolute;
    width: 100%;
    top: 153px;
    border-top: 3px dashed #f5d98f;
}
.road-line-vertical {
    position: absolute;
    height: 100%;
    left: 50%;
    border-left: 3px dashed #f5d98f;
}
.car {
    position: absolute;
    z-index: 3;
    width: 52px;
    height: 83px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 900;
    color: white;
    box-shadow: 0 5px 12px rgba(0,0,0,.3);
    border: 3px solid rgba(255,255,255,.7);
}
.car-left {
    left: calc(50% - 145px);
    top: 113px;
    background: #b58a45;
    transform: rotate(90deg);
}
.car-right {
    left: calc(50% + 90px);
    top: 113px;
    background: #356b9b;
    transform: rotate(-90deg);
}
.road-direction {
    position: absolute;
    color: white;
    font-size: 23px;
    z-index: 2;
    font-weight: bold;
}
.direction-left {left: 17%;top: 135px}
.direction-right {right: 17%;top: 135px}
.direction-top {left: calc(50% - 8px);top: 18px}
.direction-bottom {left: calc(50% - 8px);bottom: 18px}
.scene-caption {
    position: absolute;
    z-index: 4;
    left: 15px;
    top: 15px;
    color: #17202b;
    font-size: 11px;
    font-weight: 800;
    background: rgba(255,255,255,.85);
    padding: 7px 11px;
    border-radius: 8px;
}
.scenario-description {
    color: #777f8b;
    line-height: 1.7;
}
.scenario-question {
    font-size: 19px;
    color: #17202b;
    margin: 22px 0 15px;
}
.scenario-answers {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 12px;
}
.scenario-answer {
    background: #faf9f6;
    border: 1px solid #e7e1d7;
    border-radius: 13px;
    padding: 16px;
    text-align: left;
    cursor: pointer;
    color: #263242;
    font-weight: 700;
    min-height: 70px;
}
.scenario-answer:hover {
    border-color: #b58a45;
    background: #f7f0e3;
    transform: translateY(-2px);
}
.scenario-answer:disabled {
    cursor: default;
    opacity: 1;
}
.scenario-answer.correct {
    border-color: #31956e;
    background: #eaf5ef;
    color: #237454;
}
.scenario-answer.wrong {
    border-color: #c65353;
    background: #fbefed;
    color: #b34d49;
}
.scenario-feedback {
    display: none;
    margin-top: 18px;
    padding: 17px;
    border-radius: 13px;
    line-height: 1.7;
}
.scenario-feedback.show {display:block}
.scenario-feedback.good {
    background: #eaf5ef;
    color: #237454;
}
.scenario-feedback.bad {
    background: #fbefed;
    color: #a94442;
}
.intersection-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 23px;
    flex-wrap: wrap;
}
.intersection-progress {
    height: 7px;
    background: #eeeae2;
    border-radius: 20px;
    overflow: hidden;
    margin: 18px 0;
}
.intersection-progress span {
    display: block;
    width: 0;
    height: 100%;
    background: linear-gradient(90deg,#a77a37,#e2c27e);
    transition: width .3s;
}
.intersection-result {
    display: none;
    text-align: center;
    padding: 35px 20px;
}
.intersection-result h2 {
    color: #17202b;
    font-size: 30px;
}
.intersection-result strong {
    display: block;
    font-size: 55px;
    color: #a77a37;
    margin: 15px;
}
@media(max-width:700px) {
    .intersection-stats {grid-template-columns:1fr}
    .scenario-answers {grid-template-columns:1fr}
    .intersection-box {padding:17px}
    .intersection-hero {padding:25px}
    .road-scene {height:260px}
    .road-horizontal {top:85px}
    .road-vertical {height:100%;width:90px;left:calc(50% - 45px)}
    .road-line-horizontal {top:139px}
    .car-left {left:calc(50% - 125px);top:99px}
    .car-right {left:calc(50% + 73px);top:99px}
}
</style>

<div class="intersection-page">

<section class="intersection-hero">
    <span class="intersection-label">ROADRULES KZ / PRACTICE</span>
    <h1>Интерактивті қиылыстар</h1>
    <p>
        Жол жағдайларын талда, қозғалыс басымдығын анықта
        және жүргізушілік біліміңді тексер.
    </p>
</section>

<div class="intersection-stats">
    <div class="intersection-stat">
        <strong id="scenarioCount">5</strong>
        <span>Практикалық жағдай</span>
    </div>
    <div class="intersection-stat">
        <strong id="score">0</strong>
        <span>Жинаған ұпай</span>
    </div>
    <div class="intersection-stat">
        <strong id="progressText">1 / 5</strong>
        <span>Ағымдағы тапсырма</span>
    </div>
</div>

<section class="intersection-box" id="game">

    <div class="intersection-top">
        <h2 id="scenarioTitle"></h2>
        <span class="intersection-number" id="scenarioNumber"></span>
    </div>

    <p class="scenario-description" id="scenarioDescription"></p>

    <div class="road-scene">
        <span class="scene-caption">ЖОЛ ЖАҒДАЙЫНЫҢ СХЕМАСЫ</span>
        <div class="road-horizontal"></div>
        <div class="road-vertical"></div>
        <div class="road-line-horizontal"></div>
        <div class="road-line-vertical"></div>

        <span class="road-direction direction-left">→</span>
        <span class="road-direction direction-right">←</span>
        <span class="road-direction direction-top">↓</span>
        <span class="road-direction direction-bottom">↑</span>

        <div class="car car-left">A</div>
        <div class="car car-right">B</div>
    </div>

    <h3 class="scenario-question" id="scenarioQuestion"></h3>

    <div class="scenario-answers" id="answers"></div>

    <div class="scenario-feedback" id="feedback"></div>

    <div class="intersection-progress">
        <span id="progressBar"></span>
    </div>

    <div class="intersection-actions">
        <span id="answerStatus">Жауап нұсқасын таңда.</span>
        <button class="btn" id="nextButton" type="button" disabled>
            Келесі тапсырма
        </button>
    </div>

</section>

<section class="intersection-box intersection-result" id="result">
    <span class="intersection-label">PRACTICE COMPLETED</span>
    <h2>Тапсырмалар аяқталды!</h2>
    <strong id="finalScore">0 / 5</strong>
    <p id="finalMessage"></p>
    <button class="btn" onclick="restartGame()">Қайта бастау</button>
</section>

</div>

<script>
const scenarios = <?= json_encode(
    $scenarios,
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

let current = 0;
let score = 0;
let answered = false;

const title = document.getElementById('scenarioTitle');
const description = document.getElementById('scenarioDescription');
const question = document.getElementById('scenarioQuestion');
const answers = document.getElementById('answers');
const feedback = document.getElementById('feedback');
const nextButton = document.getElementById('nextButton');

function renderScenario() {
    answered = false;

    const item = scenarios[current];

    title.textContent = item.title;
    description.textContent = item.description;
    question.textContent = item.question;

    document.getElementById('scenarioNumber').textContent =
        'ТАПСЫРМА ' + (current + 1);

    document.getElementById('progressText').textContent =
        (current + 1) + ' / ' + scenarios.length;

    document.getElementById('progressBar').style.width =
        (current / scenarios.length * 100) + '%';

    document.getElementById('answerStatus').textContent =
        'Жауап нұсқасын таңда.';

    feedback.className = 'scenario-feedback';
    feedback.textContent = '';

    nextButton.disabled = true;
    nextButton.textContent =
        current === scenarios.length - 1
        ? 'Нәтижені көру'
        : 'Келесі тапсырма';

    answers.innerHTML = '';

    Object.entries(item.answers).forEach(([key, value]) => {
        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'scenario-answer';
        button.textContent = value;

        button.addEventListener('click', () => checkAnswer(key, button));

        answers.appendChild(button);
    });
}

function checkAnswer(selected, button) {
    if (answered) return;

    answered = true;

    const item = scenarios[current];
    const buttons = [...answers.querySelectorAll('button')];

    buttons.forEach(b => b.disabled = true);

    if (selected === item.correct) {
        score++;
        button.classList.add('correct');

        feedback.className = 'scenario-feedback show good';
        feedback.textContent = 'Дұрыс жауап! ' + item.explanation;

        document.getElementById('answerStatus').textContent =
            'Дұрыс жауап: +1 ұпай';
    } else {
        button.classList.add('wrong');

        const correctButton = buttons.find(
            b => b.textContent === item.answers[item.correct]
        );

        if (correctButton) correctButton.classList.add('correct');

        feedback.className = 'scenario-feedback show bad';
        feedback.textContent =
            'Қате жауап. Дұрыс жауап: ' +
            item.answers[item.correct] + '. ' +
            item.explanation;

        document.getElementById('answerStatus').textContent =
            'Бұл жолы дұрыс болмады.';
    }

    document.getElementById('score').textContent = score;

    nextButton.disabled = false;
}

nextButton.addEventListener('click', () => {
    if (!answered) return;

    current++;

    if (current < scenarios.length) {
        renderScenario();
    } else {
        showResult();
    }
});

function showResult() {
    document.getElementById('game').style.display = 'none';

    const result = document.getElementById('result');
    result.style.display = 'block';

    document.getElementById('finalScore').textContent =
        score + ' / ' + scenarios.length;

    document.getElementById('progressBar').style.width = '100%';

    document.getElementById('finalMessage').textContent =
        score === scenarios.length
        ? 'Өте жақсы! Барлық тапсырманы дұрыс орындадың.'
        : score >= 3
        ? 'Жақсы нәтиже! Тағы да жаттығып көр.'
        : 'Жол ережелерін қайталап, қайта сынап көр.';
}

function restartGame() {
    current = 0;
    score = 0;

    document.getElementById('score').textContent = 0;
    document.getElementById('game').style.display = 'block';
    document.getElementById('result').style.display = 'none';

    renderScenario();
}

renderScenario();
</script>

<?php require 'includes/footer.php'; ?>