<?php
require 'includes/header.php';

$categories = [
    'warning' => 'Ескерту белгілері',
    'priority' => 'Басымдық белгілері',
    'prohibition' => 'Тыйым салу белгілері',
    'mandatory' => 'Міндеттеу белгілері',
    'information' => 'Ақпараттық белгілер',
    'service' => 'Сервис белгілері'
];

$signs = [
    [
        'category' => 'warning',
        'name' => 'Теміржол өткелі',
        'number' => '1.1',
        'description' => 'Алда шлагбаумы бар теміржол өткелі бар екенін ескертеді.',
        'rule' => 'Жүргізуші жылдамдықты азайтып, теміржолдан өтуге дайын болуы керек.',
        'symbol' => '🚂'
    ],
    [
        'category' => 'warning',
        'name' => 'Қауіпті бұрылыс',
        'number' => '1.11.1',
        'description' => 'Алда оңға қарай қауіпті бұрылыс бар.',
        'rule' => 'Жылдамдықты азайтып, жолдың бағытын ескеру қажет.',
        'symbol' => '↪'
    ],
    [
        'category' => 'warning',
        'name' => 'Жаяу жүргіншілер өткелі',
        'number' => '1.22',
        'description' => 'Алда жаяу жүргіншілер өткелі бар.',
        'rule' => 'Жүргізуші жаяу жүргіншілерге ерекше назар аударуы керек.',
        'symbol' => '🚶'
    ],
    [
        'category' => 'priority',
        'name' => 'Басты жол',
        'number' => '2.1',
        'description' => 'Бұл жолда келе жатқан көлік құралдарына басымдық беріледі.',
        'rule' => 'Басқа жолдан қосылатын жүргізушілер жол беруі керек.',
        'symbol' => '◆'
    ],
    [
        'category' => 'priority',
        'name' => 'Жол беріңіз',
        'number' => '2.4',
        'description' => 'Басқа жолмен келе жатқан көлік құралдарына жол беру қажет.',
        'rule' => 'Қажет болған жағдайда тоқтап, басымдықтағы көлікті өткізу керек.',
        'symbol' => '▽'
    ],
    [
        'category' => 'prohibition',
        'name' => 'Кіруге тыйым салынады',
        'number' => '3.1',
        'description' => 'Барлық көлік құралдарының осы бағытта жүруіне тыйым салынады.',
        'rule' => 'Белгі тұрған бағытқа кіруге болмайды.',
        'symbol' => '⛔'
    ],
    [
        'category' => 'prohibition',
        'name' => 'Жүруге тыйым салынады',
        'number' => '3.2',
        'description' => 'Көлік құралдарының жүруіне тыйым салынады.',
        'rule' => 'Белгінің қолданылу аймағында жүруге болмайды.',
        'symbol' => '🚫'
    ],
    [
        'category' => 'prohibition',
        'name' => 'Басып озуға тыйым салынады',
        'number' => '3.20',
        'description' => 'Басқа көлік құралдарын басып озуға тыйым салынады.',
        'rule' => 'Белгі талаптарын сақтап, басып озу маневрін жасамау керек.',
        'symbol' => '🚗'
    ],
    [
        'category' => 'mandatory',
        'name' => 'Тура жүру',
        'number' => '4.1.1',
        'description' => 'Көлік құралы тек тура бағытта жүруі керек.',
        'rule' => 'Белгі көрсеткен бағытпен жүру қажет.',
        'symbol' => '↑'
    ],
    [
        'category' => 'mandatory',
        'name' => 'Оңға бұрылу',
        'number' => '4.1.2',
        'description' => 'Көлік құралы оңға қарай жүруі керек.',
        'rule' => 'Белгі көрсеткен бағытты орындау қажет.',
        'symbol' => '→'
    ],
    [
        'category' => 'information',
        'name' => 'Автомагистраль',
        'number' => '5.1',
        'description' => 'Автомагистраль басталатын жерді көрсетеді.',
        'rule' => 'Автомагистральға арналған қозғалыс талаптарын сақтау керек.',
        'symbol' => '▰'
    ],
    [
        'category' => 'information',
        'name' => 'Жаяу жүргіншілер өткелі',
        'number' => '5.19.1',
        'description' => 'Жаяу жүргіншілер өткелінің орнын көрсетеді.',
        'rule' => 'Өткелге жақындағанда жылдамдықты азайтып, жаяу жүргіншілерді өткізу керек.',
        'symbol' => '🚶'
    ],
    [
        'category' => 'service',
        'name' => 'Медициналық пункт',
        'number' => '7.1',
        'description' => 'Жақын жерде медициналық көмек көрсету пункті бар.',
        'rule' => 'Қажет болған жағдайда медициналық көмек алуға болады.',
        'symbol' => '+'
    ],
    [
        'category' => 'service',
        'name' => 'Жанармай құю станциясы',
        'number' => '7.3',
        'description' => 'Жақын жерде жанармай құю станциясы орналасқан.',
        'rule' => 'Жүргізушілерге жанармай құю орнын көрсетеді.',
        'symbol' => 'АЗС'
    ]
];

$search = mb_strtolower(trim($_GET['search'] ?? ''));
$selected = $_GET['category'] ?? 'all';

$filtered = array_filter($signs, function ($sign) use ($search, $selected) {
    $matchesCategory = $selected === 'all' || $sign['category'] === $selected;

    $text = mb_strtolower(
        $sign['name'] . ' ' .
        $sign['number'] . ' ' .
        $sign['description']
    );

    $matchesSearch = $search === '' || mb_strpos($text, $search) !== false;

    return $matchesCategory && $matchesSearch;
});
?>

<style>
.signs-hero {
    background: linear-gradient(120deg,#111b29,#293e54);
    color: white;
    padding: 35px;
    border-radius: 22px;
    margin-bottom: 30px;
}
.signs-hero h1 {color:white;margin-bottom:10px}
.signs-hero p {color:#d1d7df}
.sign-search {
    display:flex;
    gap:12px;
    margin:25px 0;
    flex-wrap:wrap;
}
.sign-search input {
    flex:1;
    min-width:220px;
    padding:14px;
    border:1px solid #ddd;
    border-radius:12px;
}
.sign-search select {
    padding:14px;
    border:1px solid #ddd;
    border-radius:12px;
}
.signs-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}
.sign-card {
    background:white;
    border:1px solid #e8e2d8;
    border-radius:18px;
    padding:23px;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
}
.sign-card:hover {
    transform:translateY(-4px);
    border-color:#b58a45;
}
.sign-visual {
    height:110px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:55px;
    background:#f7f3eb;
    border-radius:14px;
    margin-bottom:17px;
}
.sign-number {
    color:#a77a37;
    font-weight:bold;
    font-size:13px;
}
.sign-card h3 {margin:8px 0;color:#17202b}
.sign-card p {color:#777;font-size:14px;line-height:1.6}
.sign-rule {
    background:#f8f5ef;
    border-left:3px solid #b58a45;
    padding:12px;
    margin-top:14px;
    border-radius:7px;
    font-size:13px;
}
.signs-empty {
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
}
</style>

<section class="signs-hero">
    <small>ROADRULES KZ</small>
    <h1>Жол белгілерінің анықтамалығы</h1>
    <p>Қазақстан жолдарындағы белгілерді үйрен және олардың мағынасын түсін.</p>
</section>

<form method="get" class="sign-search">
    <input
        type="search"
        name="search"
        placeholder="Белгіні іздеу..."
        value="<?= e($search) ?>"
    >

    <select name="category">
        <option value="all">Барлық санат</option>

        <?php foreach ($categories as $key => $category): ?>
            <option value="<?= e($key) ?>"
                <?= $selected === $key ? 'selected' : '' ?>>
                <?= e($category) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button class="btn" type="submit">Іздеу</button>
</form>

<div class="heading">
    <h2>Жол белгілері</h2>
    <p>Табылған белгілер саны: <?= count($filtered) ?></p>
</div>

<div class="signs-grid">

<?php foreach ($filtered as $sign): ?>

    <article class="sign-card">

        <div class="sign-visual">
            <?= e($sign['symbol']) ?>
        </div>

        <span class="sign-number">
            № <?= e($sign['number']) ?>
        </span>

        <h3><?= e($sign['name']) ?></h3>

        <p><?= e($sign['description']) ?></p>

        <div class="sign-rule">
            <b>Ереже:</b><br>
            <?= e($sign['rule']) ?>
        </div>

        <small>
            <?= e($categories[$sign['category']]) ?>
        </small>

    </article>

<?php endforeach; ?>

</div>

<?php if (count($filtered) === 0): ?>
    <div class="signs-empty">
        <h3>Белгі табылмады</h3>
        <p>Іздеу сөзін немесе санатты өзгертіп көр.</p>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>