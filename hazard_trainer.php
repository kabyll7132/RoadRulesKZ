<?php
require 'config.php';

login_required();

if (user()['role'] !== 'client') {
    http_response_code(403);
    exit('Бұл бөлім тек клиенттерге арналған.');
}

$scenarios = [
    [
        'title' => 'Жаяу жүргінші өткелі',
        'situation' => 'Сен көлікпен келе жатырсың. Алдыңда реттелмейтін жаяу жүргінші өткелі бар. Жаяу жүргінші жолдан өтуге дайындалып тұр.',
        'question' => 'Қандай әрекет жасау керек?',
        'options' => [
            'A' => 'Жылдамдықты арттырып өтіп кету',
            'B' => 'Жаяу жүргіншіге жол беру үшін тоқтау',
            'C' => 'Дыбыс сигналын беру',
            'D' => 'Қарсы жолаққа шығу'
        ],
        'correct' => 'B',
        'explanation' => 'Жүргізуші жаяу жүргінші өткелінен өтіп бара жатқан немесе өтуге кіріскен жаяу жүргіншіге жол беруі керек.'
    ],
    [
        'title' => 'Бағдаршамның қызыл түсі',
        'situation' => 'Сен қиылысқа жақындадың. Бағдаршамда қызыл түс жанды.',
        'question' => 'Қалай әрекет етесің?',
        'options' => [
            'A' => 'Қиылыстан жылдам өтіп кету',
            'B' => 'Тоқтау сызығының алдында тоқтау',
            'C' => 'Жылдамдықты азайтып өту',
            'D' => 'Басқа көліктерге қарап шешім қабылдау'
        ],
        'correct' => 'B',
        'explanation' => 'Қызыл бағдаршам сигналы қозғалысқа тыйым салады. Тоқтау сызығы болса, оның алдында тоқтау қажет.'
    ],
    [
        'title' => 'Тайғақ жол',
        'situation' => 'Қыс мезгілі. Жол мұз болып жатыр. Алдыңдағы көлік кенеттен тежеді.',
        'question' => 'Қандай әрекет қауіпсіз?',
        'options' => [
            'A' => 'Кенет тежегішті басу және рөлді күрт бұру',
            'B' => 'Қауіпсіз арақашықтықты сақтап, жылдамдықты бірқалыпты азайту',
            'C' => 'Алдыңғы көлікке жақындау',
            'D' => 'Қарсы жолаққа шығу'
        ],
        'correct' => 'B',
        'explanation' => 'Тайғақ жолда қауіпсіз арақашықтық пен жылдамдықты сақтау маңызды. Кенет маневр жасау көліктің сырғанауына әкелуі мүмкін.'
    ],
    [
        'title' => 'Жедел жәрдем көлігі',
        'situation' => 'Арнайы жарық және дыбыс сигналдарын қосқан жедел жәрдем көлігі жақындап келеді.',
        'question' => 'Не істеу керек?',
        'options' => [
            'A' => 'Қозғалысты жалғастыру',
            'B' => 'Оның өтуіне кедергі келтірмеу үшін жол беру',
            'C' => 'Оның артынан жылдам жүру',
            'D' => 'Көлікті жолдың ортасында тоқтату'
        ],
        'correct' => 'B',
        'explanation' => 'Арнайы жарық және дыбыс сигналдары қосылған жедел көлікке жол беру керек.'
    ],
    [
        'title' => 'Қиылыстағы бұрылыс',
        'situation' => 'Сен қиылыста солға бұрылғың келеді. Қарсы бағыттан түзу жүріп келе жатқан көлік бар.',
        'question' => 'Қандай әрекет жасау керек?',
        'options' => [
            'A' => 'Бірінші болып бұрылу',
            'B' => 'Қарсы келе жатқан көлікке жол беру',
            'C' => 'Жылдамдықты арттыру',
            'D' => 'Дыбыс сигналын беру'
        ],
        'correct' => 'B',
        'explanation' => 'Тең дәрежелі жолдар қиылысында солға бұрылған кезде қарсы бағыттан түзу немесе оңға жүріп келе жатқан көлікке жол беру қажет.'
    ]
];

require 'includes/header.php';
?>

<style>
.hazard-page {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.hazard-hero {
    padding: 28px;
    border-radius: 18px;
    color: white;
    background: linear-gradient(120deg, #10243d, #234c69);
}

.hazard-hero h1 {
    color: white;
    margin: 0 0 10px;
}

.hazard-hero p {
    color: #d7e3ee;
    margin: 0;
}

.hazard-progress {
    height: 9px;
    background: #e5eaf0;
    border-radius: 20px;
    overflow: hidden;
    margin-top: 18px;
}

.hazard-progress div {
    height: 100%;
    width: 0;
    background: #d6a84f;
    transition: width .3s;
}

.hazard-card {
    background: white;
    padding: 25px;
    border: 1px solid #e5eaf0;
    border-radius: 16px;
}

.hazard-label {
    display: inline-block;
    background: #f4ead5;
    color: #9a6d22;
    padding: 7px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
}

.hazard-situation {
    background: #f5f8fa;
    padding: 18px;
    border-radius: 12px;
    margin: 18px 0;
    line-height: 1.7;
    color: #30495a;
}

.hazard-option {
    display: block;
    padding: 14px;
    margin-top: 10px;
    border: 1px solid #e5eaf0;
    border-radius: 10px;
    cursor: pointer;
    transition: .2s;
}

.hazard-option:hover {
    background: #f5f8fa;
    border-color: #b68b3c;
}

.hazard-option input {
    margin-right: 10px;
}

.hazard-option.selected {
    border-color: #b68b3c;
    background: #fff9ed;
}

.hazard-buttons {
    display: flex;
    gap: 12px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.hazard-feedback {
    display: none;
    padding: 18px;
    border-radius: 12px;
    margin-top: 18px;
    line-height: 1.6;
}

.hazard-feedback.correct {
    display: block;
    background: #edf8f2;
    border: 1px solid #c9ead7;
    color: #207a51;
}

.hazard-feedback.wrong {
    display: block;
    background: #fff1ef;
    border: 1px solid #f3d0ca;
    color: #b94d3e;
}

.hazard-result {
    text-align: center;
}

.hazard-result strong {
    display: block;
    font-size: 55px;
    color: #b68b3c;
    margin: 15px 0;
}

.hazard-hidden {
    display: none;
}

@media(max-width:600px) {
    .hazard-card {
        padding: 17px;
    }

    .hazard-hero {
        padding: 21px;
    }
}
</style>

<div class="hazard-page">

    <section class="hazard-hero">
        <h1>Қауіпті жағдайлар тренажері</h1>

        <p>
            Жолдағы түрлі жағдайларды шешіп, дұрыс әрекет жасауды үйрен.
        </p>

        <div class="hazard-progress">
            <div id="hazardFill"></div>
        </div>

        <p style="margin-top:10px;">
            Сұрақ: <span id="hazardStep">1 / 5</span>
        </p>
    </section>

    <section class="hazard-card" id="hazardQuestion">

        <span class="hazard-label" id="hazardTitle"></span>

        <div class="hazard-situation" id="hazardSituation"></div>

        <h3 id="hazardQuestionText"></h3>

        <div id="hazardOptions"></div>

        <div class="hazard-feedback" id="hazardFeedback"></div>

        <div class="hazard-buttons">

            <button type="button" class="btn" id="hazardCheck">
                Жауапты тексеру
            </button>

            <button type="button" class="btn ghost hazard-hidden" id="hazardNext">
                Келесі жағдай
            </button>

        </div>

    </section>

    <section class="hazard-card hazard-result hazard-hidden" id="hazardResult">

        <h2>Тренажер аяқталды</h2>

        <strong id="hazardScore">0 / 5</strong>

        <p id="hazardMessage"></p>

        <button type="button" class="btn" onclick="restartHazard()">
            Қайта бастау
        </button>

    </section>

</div>

<script>
const hazardScenarios = <?= json_encode(
    $scenarios,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
) ?>;

let hazardIndex = 0;
let hazardScore = 0;
let hazardAnswered = false;

const hazardTitle = document.getElementById('hazardTitle');
const hazardSituation = document.getElementById('hazardSituation');
const hazardQuestionText = document.getElementById('hazardQuestionText');
const hazardOptions = document.getElementById('hazardOptions');
const hazardFeedback = document.getElementById('hazardFeedback');
const hazardCheck = document.getElementById('hazardCheck');
const hazardNext = document.getElementById('hazardNext');

function showHazardQuestion() {
    const item = hazardScenarios[hazardIndex];

    hazardAnswered = false;

    hazardTitle.textContent = item.title;
    hazardSituation.textContent = item.situation;
    hazardQuestionText.textContent = item.question;

    hazardOptions.innerHTML = '';

    Object.entries(item.options).forEach(([key, value]) => {
        const label = document.createElement('label');
        label.className = 'hazard-option';

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'hazardAnswer';
        radio.value = key;

        radio.addEventListener('change', () => {
            document.querySelectorAll('.hazard-option').forEach(option => {
                option.classList.remove('selected');
            });

            label.classList.add('selected');
        });

        label.appendChild(radio);
        label.appendChild(document.createTextNode(key + '. ' + value));

        hazardOptions.appendChild(label);
    });

    hazardFeedback.className = 'hazard-feedback';
    hazardFeedback.textContent = '';

    hazardCheck.classList.remove('hazard-hidden');
    hazardNext.classList.add('hazard-hidden');

    document.getElementById('hazardStep').textContent =
        (hazardIndex + 1) + ' / ' + hazardScenarios.length;

    document.getElementById('hazardFill').style.width =
        (hazardIndex / hazardScenarios.length * 100) + '%';
}

hazardCheck.addEventListener('click', () => {
    if (hazardAnswered) return;

    const selected = document.querySelector(
        'input[name="hazardAnswer"]:checked'
    );

    if (!selected) {
        alert('Алдымен жауапты таңда.');
        return;
    }

    hazardAnswered = true;

    const item = hazardScenarios[hazardIndex];
    const correct = selected.value === item.correct;

    if (correct) {
        hazardScore++;

        hazardFeedback.className = 'hazard-feedback correct';
        hazardFeedback.textContent =
            'Дұрыс жауап! ' + item.explanation;
    } else {
        hazardFeedback.className = 'hazard-feedback wrong';
        hazardFeedback.textContent =
            'Қате жауап. Дұрыс жауап: ' +
            item.correct + '. ' + item.explanation;
    }

    hazardCheck.classList.add('hazard-hidden');
    hazardNext.classList.remove('hazard-hidden');
});

hazardNext.addEventListener('click', () => {
    hazardIndex++;

    if (hazardIndex < hazardScenarios.length) {
        showHazardQuestion();
    } else {
        finishHazard();
    }
});

function finishHazard() {
    document.getElementById('hazardQuestion').classList.add('hazard-hidden');
    document.getElementById('hazardResult').classList.remove('hazard-hidden');

    document.getElementById('hazardScore').textContent =
        hazardScore + ' / ' + hazardScenarios.length;

    document.getElementById('hazardFill').style.width = '100%';

    let message = '';

    if (hazardScore === 5) {
        message = 'Өте жақсы! Барлық жағдайды дұрыс шештің.';
    } else if (hazardScore >= 3) {
        message = 'Жақсы нәтиже! Кейбір тақырыптарды қайталап шық.';
    } else {
        message = 'Жол ережелерін тағы бір рет қайталап, қайта байқап көр.';
    }

    document.getElementById('hazardMessage').textContent = message;
}

function restartHazard() {
    hazardIndex = 0;
    hazardScore = 0;

    document.getElementById('hazardQuestion').classList.remove('hazard-hidden');
    document.getElementById('hazardResult').classList.add('hazard-hidden');

    showHazardQuestion();
}

showHazardQuestion();
</script>

<?php require 'includes/footer.php'; ?>