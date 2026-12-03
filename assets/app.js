document.addEventListener('DOMContentLoaded', function () {

    const questions = document.querySelectorAll('.question');
    const form = document.getElementById('quiz');

    if (questions.length === 0 || !form) {
        return;
    }

    let current = 0;

    const step = document.getElementById('step');
    const fill = document.getElementById('fill');
    const timer = document.getElementById('timer');

    // Сұрақтарды көрсету
    function showQuestion() {

        questions.forEach(function (question, index) {

            question.style.display =
                index === current ? 'block' : 'none';

        });

        if (step) {
            step.textContent =
                (current + 1) + ' / ' + questions.length;
        }

        if (fill) {
            fill.style.width =
                ((current + 1) / questions.length * 100) + '%';
        }

    }

    // Келесі сұрақ
    document.querySelectorAll('.next').forEach(function (button) {

        button.addEventListener('click', function () {

            const selected =
                questions[current].querySelector('input[type="radio"]:checked');

            if (!selected) {
                alert('Алдымен жауапты таңда!');
                return;
            }

            if (current < questions.length - 1) {
                current++;
                showQuestion();
            }

        });

    });

    // Алдыңғы сұрақ
    document.querySelectorAll('.prev').forEach(function (button) {

        button.addEventListener('click', function () {

            if (current > 0) {
                current--;
                showQuestion();
            }

        });

    });

    // Бастапқы сұрақ
    showQuestion();

    // Уақыт санау
    let seconds = window.quizTime || 900;

    function updateTimer() {

        if (!timer) {
            return;
        }

        let minutes = Math.floor(seconds / 60);
        let remainingSeconds = seconds % 60;

        timer.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(remainingSeconds).padStart(2, '0');

        if (seconds <= 0) {

            clearInterval(countdown);

            alert('Уақыт аяқталды!');

            form.submit();

            return;
        }

        seconds--;

    }

    updateTimer();

    const countdown = setInterval(updateTimer, 1000);

});