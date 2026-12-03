# RoadRules KZ — working PHP/MySQL web app

## XAMPP орнату
1. Apache және MySQL қос.
2. RoadRulesKZ бумасын `C:\xampp\htdocs\` ішіне сал.
3. phpMyAdmin → Import → `database.sql` файлын импортта.
4. `config.php` ішіндегі DB баптауларын тексер.
5. `http://localhost/RoadRulesKZ/` аш.

## Admin жасау
Сайтта кәдімгі аккаунт тірке. Содан кейін phpMyAdmin SQL терезесінде email-ді өз email-іңе ауыстырып орында:
`UPDATE users SET role='admin' WHERE email='you@example.com';`
Қайта кіргенде Admin панелі ашылады.

## Функциялар
- Тіркелу/кіру, password_hash және сессия.
- Admin / Client рөлдері.
- KZ/RU/EN тіл ауыстырғышы (әзірге навигацияның аудармасы; контентті толық локализациялау келесі қадам).
- Тақырыптық тесттер және толық емтихан режимі.
- Таймер, сұрақ навигациясы, автоматты балл/пайыз.
- Нәтижелерді сақтау және тарих.
- Admin сұрақ қосу/жою, PDF материал жүктеу.
- Power BI үшін CSV экспорт: Admin → Power BI / CSV → Power BI Desktop → Get Data → Text/CSV.

## GitHub
`git init`
`git add .`
`git commit -m "Initial RoadRules KZ app"`
`git branch -M main`
`git remote add origin https://github.com/YOUR_USERNAME/roadrules-kz.git`
`git push -u origin main`

Ескерту: сұрақтар — демонстрациялық мысалдар, ресми емтихан базасы емес. CSV экспорт Power BI-ға дерек береді; Power BI есепті Power BI Desktop ішінде құрастыру қажет.
