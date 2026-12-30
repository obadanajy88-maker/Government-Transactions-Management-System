(() => {
    const form = document.getElementById('passport-form');
    const steps = [document.getElementById('step-1'), document.getElementById('step-2')];
    const progress = [document.getElementById('progress-1'), document.getElementById('progress-2')];

    function showStep(number, focus = false) {
        steps.forEach((step, index) => {
            step.hidden = index + 1 !== number;
            if (step.hidden) {
                progress[index].removeAttribute('aria-current');
            } else {
                progress[index].setAttribute('aria-current', 'step');
            }
        });

        if (focus) {
            const heading = document.getElementById('step-' + number + '-title');
            heading.focus({ preventScroll: true });
            document.querySelector('.passport-steps').scrollIntoView({
                block: 'start',
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
            });
        }
    }

    document.getElementById('next-btn').addEventListener('click', () => showStep(2, true));
    document.getElementById('back-btn').addEventListener('click', () => showStep(1, true));
    showStep(Number(form.dataset.startStep));

    const birthDate = document.getElementById('date_of_birth');
    const birthParts = document.getElementById('birth-date-parts');
    const birthDay = document.getElementById('birth-day');
    const birthMonth = document.getElementById('birth-month');
    const birthYear = document.getElementById('birth-year');
    const birthHint = document.getElementById('birth-date-hint');
    const latestBirthDate = birthDate.max;
    const birthDateFormat = new Intl.DateTimeFormat('ar-SY', {
        calendar: 'gregory',
        timeZone: 'UTC',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
    const [savedYear, savedMonth, savedDay] = birthDate.value.split('-');

    birthYear.value = savedYear || '';
    birthMonth.value = savedMonth ? String(Number(savedMonth)) : '';
    birthDay.value = savedDay ? String(Number(savedDay)) : '';
    birthDate.type = 'hidden';
    birthDate.required = false;
    birthParts.hidden = false;

    function showBirthHint(message, invalid = false) {
        birthHint.textContent = message;
        birthHint.dataset.state = invalid ? 'error' : '';
    }

    function updateBirthDate() {
        birthDate.value = '';
        birthDay.setCustomValidity('');
        birthYear.setCustomValidity('');
        showBirthHint('اختر اليوم والشهر وأدخل سنة الميلاد.');

        const year = birthYear.valueAsNumber;
        const month = Number(birthMonth.value);
        const day = Number(birthDay.value);
        const hasValidYear = birthYear.value && birthYear.validity.valid;
        const lastDay = month
            ? new Date(Date.UTC(hasValidYear ? year : 2000, month, 0)).getUTCDate()
            : 31;

        for (const option of birthDay.options) {
            option.hidden = option.disabled = Number(option.value) > lastDay;
        }
        if (day > lastDay) birthDay.value = '';

        if (birthYear.value && !hasValidYear) {
            birthYear.setCustomValidity('أدخل سنة ميلاد صحيحة.');
            showBirthHint(birthYear.validationMessage, true);
            return;
        }
        if (day > lastDay) {
            showBirthHint('اختر يوماً من أيام الشهر المحدد.', true);
            return;
        }
        if (!day || !month || !hasValidYear) return;

        const selectedBirthDate = new Date(Date.UTC(year, month - 1, day));
        const date = selectedBirthDate.toISOString().slice(0, 10);
        if (date > latestBirthDate) {
            birthDay.setCustomValidity('يجب أن يكون تاريخ الميلاد قبل اليوم.');
            showBirthHint(birthDay.validationMessage, true);
            return;
        }

        birthDate.value = date;
        showBirthHint(birthDateFormat.format(selectedBirthDate));
    }

    for (const part of [birthDay, birthMonth, birthYear]) {
        part.disabled = false;
        part.required = true;
        part.setAttribute('aria-describedby', 'birth-date-hint');
        part.addEventListener('input', updateBirthDate);
        part.addEventListener('change', updateBirthDate);
    }
    updateBirthDate();

    const kind = document.getElementById('kind');
    const previous = document.getElementById('previous_passport_number');
    const previousField = document.getElementById('old-passport-field');

    function toggleOldPassport() {
        const renewal = kind.value === 'renewal';
        previousField.hidden = !renewal;
        previous.required = renewal;
        if (!renewal) previous.value = '';
    }

    kind.addEventListener('change', toggleOldPassport);
    toggleOldPassport();

    const attachments = document.getElementById('attachments');
    const fileInfo = document.getElementById('file-info');
    const fileHint = fileInfo.textContent.trim();

    attachments.addEventListener('change', () => {
        const files = Array.from(attachments.files);
        fileInfo.dataset.state = '';

        const invalidMessage = files.length > 3
            ? 'الحد الأقصى 3 ملفات فقط.'
            : files.some(file => file.size > 2 * 1024 * 1024)
                ? 'يوجد ملف أكبر من 2 ميغابايت.'
                : '';

        if (invalidMessage) {
            fileInfo.textContent = invalidMessage;
            fileInfo.dataset.state = 'error';
            attachments.value = '';
            return;
        }

        fileInfo.textContent = files.length ? 'عدد الملفات المختارة: ' + files.length : fileHint;
    });
})();
