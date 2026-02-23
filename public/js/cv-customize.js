document.addEventListener('DOMContentLoaded', () => {
    initCoreSkillsBuilder();
    initTemplatePrefill();
    initExperienceBuilder();
    initProjectBuilder();
    initEducationBuilder();
    initCertificationBuilder();
    initAtsKeywordMatcher();
    initProfileImagePreview();
    initSavedPreset();
});

const templateData = {
    laravel: {
        headline: 'Laravel Developer',
        summary: 'Laravel developer focused on secure, scalable, and maintainable product delivery.',
        skills: 'Laravel, PHP, REST APIs, MySQL, Redis, Docker, CI/CD, Bootstrap, Vue.js',
        experience: '- Built and maintained Laravel business applications\n- Improved API response time using caching and query optimization\n- Delivered modules with testing and clean architecture',
    },
    php: {
        headline: 'PHP Backend Developer',
        summary: 'Backend-focused PHP developer experienced in APIs, database performance, and production stability.',
        skills: 'PHP, Laravel, Symfony, REST APIs, MySQL, PostgreSQL, Redis, PHPUnit, Git',
        experience: '- Built backend systems and business workflows\n- Implemented secure auth and role-based access\n- Optimized slow queries and improved reliability',
    },
    fullstack: {
        headline: 'Full Stack Laravel Engineer',
        summary: 'Full stack engineer delivering end-to-end product features from API design to responsive frontend.',
        skills: 'Laravel, PHP, Vue.js, Livewire, JavaScript, MySQL, Redis, Docker, Tailwind, Bootstrap',
        experience: '- Developed full-stack modules for SaaS platforms\n- Built reusable UI components and API integrations\n- Managed deployment pipelines and release quality',
    },
    classic_shah: {
        headline: 'Laravel Developer',
        summary: 'Detail-oriented Laravel developer with hands-on internship experience and practical exposure to live CRM systems. Strong understanding of MVC architecture, REST APIs, and MySQL database management.',
        skills: 'Web Technologies: HTML, CSS, JavaScript, Bootstrap, Tailwind, Ajax, jQuery\nBackend Frameworks: PHP, Laravel, OOP, MVC\nDatabases: MySQL\nAPIs: REST APIs\nSoft Skills: Problem Solving, Team Collaboration, Communication, Time Management\nLanguages: Pashtu, Urdu, English',
        experience: '- Greengen CRM System (Jan 2026 - Present): Working on Laravel-based CRM for customer management and reporting\n- Laravel Developer Intern, Eden Spell (Sep 2025 - Feb 2026): Implemented backend features, authentication, and database optimization',
        projects: '- E-Commerce Web Application (Jul 2025): PHP, MySQL, HTML, CSS, JavaScript, Bootstrap\n- Shazam.edu Education Portfolio (Mar 2025): HTML, CSS, JavaScript, Bootstrap\n- Personal Portfolio Website (Sep 2024): HTML, CSS, JavaScript, Bootstrap',
    },
};

let coreSkills = [];

function initCoreSkillsBuilder() {
    const skillsField = document.getElementById('skills');
    const input = document.getElementById('skillsInput');
    const addBtn = document.getElementById('addSkillBtn');
    const tagsWrap = document.getElementById('skillsTags');
    const suggested = document.querySelector('.cv-skill-suggested');

    if (!skillsField || !input || !addBtn || !tagsWrap || !suggested) {
        return;
    }

    coreSkills = parseSkills(skillsField.value);
    renderSkills(tagsWrap, skillsField);

    addBtn.addEventListener('click', () => {
        addSkill(input.value, tagsWrap, skillsField);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') {
            return;
        }
        event.preventDefault();
        addSkill(input.value, tagsWrap, skillsField);
    });

    suggested.addEventListener('click', (event) => {
        const button = event.target.closest('.cv-skill-pill-btn');
        if (!button) {
            return;
        }
        addSkill(button.dataset.skill || '', tagsWrap, skillsField);
    });

    tagsWrap.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-skill-tag');
        if (!removeBtn) {
            return;
        }

        const value = removeBtn.dataset.skill || '';
        coreSkills = coreSkills.filter((skill) => normalizeSkill(skill) !== normalizeSkill(value));
        renderSkills(tagsWrap, skillsField);
    });

    skillsField.addEventListener('input', () => {
        const parsed = parseSkills(skillsField.value);
        if (parsed.join('|') === coreSkills.join('|')) {
            return;
        }
        coreSkills = parsed;
        renderSkills(tagsWrap, skillsField, false);
    });
}

function addSkill(rawValue, tagsWrap, skillsField) {
    const value = String(rawValue || '').trim();
    const input = document.getElementById('skillsInput');
    if (!value) {
        return;
    }

    const exists = coreSkills.some((skill) => normalizeSkill(skill) === normalizeSkill(value));
    if (!exists) {
        coreSkills.push(value);
    }

    if (input) {
        input.value = '';
        input.focus();
    }

    renderSkills(tagsWrap, skillsField);
}

function parseSkills(value) {
    return String(value || '')
        .split(/[,|\n]/g)
        .map((item) => item.trim())
        .filter(Boolean);
}

function normalizeSkill(value) {
    return String(value || '').trim().toLowerCase();
}

function renderSkills(tagsWrap, skillsField, syncText = true) {
    tagsWrap.innerHTML = '';

    coreSkills.forEach((skill) => {
        const tag = document.createElement('span');
        tag.className = 'cv-skill-tag';
        tag.innerHTML = `
            <span>${escapeHtml(skill)}</span>
            <button type="button" class="remove-skill-tag" data-skill="${escapeHtml(skill)}" aria-label="Remove skill">&times;</button>
        `;
        tagsWrap.appendChild(tag);
    });

    if (syncText) {
        skillsField.value = coreSkills.join(', ');
    }
    updateAtsMatch();
}

function initTemplatePrefill() {
    const templateSelect = document.getElementById('template_key');
    if (!templateSelect) {
        return;
    }

    templateSelect.addEventListener('change', () => {
        const selected = templateData[templateSelect.value];
        if (!selected) {
            return;
        }

        setValue('headline', selected.headline);
        setValue('summary', selected.summary);
        setValue('skills', selected.skills);
        setValue('experience', selected.experience);
        setValue('projects', selected.projects || '');
        seedExperienceFromText(selected.experience);
        seedProjectFromText(selected.projects || '');
        seedEducationFromText('');
        seedCertificationFromText('');
        updateAtsMatch();
    });
}

function initExperienceBuilder() {
    const container = document.getElementById('experienceItems');
    const addBtn = document.getElementById('addExperienceItem');
    const hiddenExperience = document.getElementById('experience');
    if (!container || !addBtn || !hiddenExperience) {
        return;
    }

    const oldExperience = (container.dataset.oldExperience || hiddenExperience.value || '').trim();
    if (oldExperience) {
        seedExperienceFromText(oldExperience);
    } else {
        addExperienceItem();
    }

    addBtn.addEventListener('click', () => {
        addExperienceItem();
        syncExperienceText();
    });

    container.addEventListener('input', () => {
        syncExperienceText();
        updateAtsMatch();
    });

    container.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-exp-item');
        if (!removeBtn) {
            return;
        }

        const card = removeBtn.closest('.cv-exp-item');
        if (card) {
            card.remove();
        }

        if (!container.querySelector('.cv-exp-item')) {
            addExperienceItem();
        }

        syncExperienceText();
        updateAtsMatch();
    });

    syncExperienceText();
}

function seedExperienceFromText(text) {
    const container = document.getElementById('experienceItems');
    if (!container) {
        return;
    }

    container.innerHTML = '';
    const rawLines = text.split(/\r\n|\r|\n/).map((item) => item.trim());
    const blocks = [];
    let current = [];

    rawLines.forEach((line) => {
        if (!line) {
            if (current.length) {
                blocks.push(current);
                current = [];
            }
            return;
        }
        current.push(line);
    });
    if (current.length) {
        blocks.push(current);
    }

    if (!blocks.length) {
        addExperienceItem();
        return;
    }

    blocks.forEach((block) => {
        const parsed = parseExperienceBlock(block);
        addExperienceItem(parsed);
    });
}

function parseExperienceBlock(lines) {
    const result = { company: '', role: '', duration: '', achievements: '' };
    if (!lines.length) {
        return result;
    }

    const first = lines[0].replace(/^-+\s*/, '');
    if (first.includes('||')) {
        const parts = first.split('||').map((item) => item.trim());
        result.company = parts[0] || '';
        result.role = parts[1] || '';
        result.duration = parts[2] || '';
    } else {
        const match = first.match(/^(.*?)(?:,\s*(.*?))?(?:\s*\((.*?)\))?$/);
        if (match) {
            result.company = (match[1] || '').trim();
            result.role = (match[2] || '').trim();
            result.duration = (match[3] || '').trim();
        } else {
            result.company = first;
        }
    }

    if (lines[1]) {
        result.achievements = lines.slice(1).join(' ').replace(/^[-:\s]+/, '').trim();
    }

    return result;
}

function addExperienceItem(data = {}) {
    const container = document.getElementById('experienceItems');
    if (!container) {
        return;
    }

    const count = container.querySelectorAll('.cv-exp-item').length + 1;
    const card = document.createElement('div');
    card.className = 'cv-exp-item mb-2';
    card.innerHTML = `
        <div class="row g-2">
            <div class="col-md-4">
                <div class="small text-uppercase text-muted fw-semibold">Company</div>
            </div>
            <div class="col-md-4">
                <div class="small text-uppercase text-muted fw-semibold">Designation</div>
            </div>
            <div class="col-md-4">
                <div class="small text-uppercase text-muted fw-semibold">Duration</div>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control exp-company" placeholder="Company" value="${escapeHtml(data.company || '')}">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control exp-role" placeholder="Designation" value="${escapeHtml(data.role || '')}">
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control exp-duration" placeholder="Duration" value="${escapeHtml(data.duration || '')}">
            </div>
            <div class="col-12 text-end">
                <button type="button" class="btn btn-outline-light btn-sm remove-exp-item" title="Remove">Remove</button>
            </div>
        </div>
    `;

    container.appendChild(card);
}

function syncExperienceText() {
    const hiddenExperience = document.getElementById('experience');
    const items = document.querySelectorAll('.cv-exp-item');
    if (!hiddenExperience || !items.length) {
        return;
    }

    const lines = [];
    items.forEach((item) => {
        const company = item.querySelector('.exp-company')?.value.trim() || '';
        const role = item.querySelector('.exp-role')?.value.trim() || '';
        const duration = item.querySelector('.exp-duration')?.value.trim() || '';

        const row = [company, role, duration].map((v) => (v || '').trim());
        if (row.some(Boolean)) {
            lines.push(row.join(' || '));
        }
        lines.push('');
    });

    hiddenExperience.value = lines.join('\n').trim();
}

function initAtsKeywordMatcher() {
    const fields = ['headline', 'summary', 'skills', 'job_description', 'experience', 'projects'];
    fields.forEach((id) => {
        const element = document.getElementById(id);
        if (!element) {
            return;
        }
        element.addEventListener('input', updateAtsMatch);
    });

    updateAtsMatch();
}

function updateAtsMatch() {
    const scoreText = document.getElementById('atsScoreText');
    const scoreBar = document.getElementById('atsScoreBar');
    const keywordList = document.getElementById('keywordMatchList');
    const scoreInput = document.getElementById('ats_score');
    if (!scoreText || !scoreBar || !keywordList || !scoreInput) {
        return;
    }

    const job = (document.getElementById('job_description')?.value || '').toLowerCase();
    const candidateText = [
        document.getElementById('headline')?.value || '',
        document.getElementById('summary')?.value || '',
        document.getElementById('skills')?.value || '',
        document.getElementById('experience')?.value || '',
        document.getElementById('projects')?.value || '',
    ].join(' ').toLowerCase();

    const jobKeywords = extractKeywords(job);
    const candidateKeywords = new Set(extractKeywords(candidateText));

    if (!jobKeywords.length) {
        scoreText.textContent = '0%';
        scoreBar.style.width = '0%';
        keywordList.textContent = 'Add target job description to see match.';
        scoreInput.value = '0';
        return;
    }

    const matched = jobKeywords.filter((keyword) => candidateKeywords.has(keyword));
    const uniqueMatched = [...new Set(matched)];
    const base = Math.min(40, jobKeywords.length);
    const score = Math.max(0, Math.min(100, Math.round((uniqueMatched.length / base) * 100)));

    scoreText.textContent = `${score}%`;
    scoreBar.style.width = `${score}%`;
    scoreInput.value = String(score);
    keywordList.textContent = uniqueMatched.length
        ? uniqueMatched.slice(0, 18).join(', ')
        : 'No keyword match yet.';
}

function extractKeywords(text) {
    const stopWords = new Set([
        'the', 'and', 'for', 'with', 'that', 'this', 'from', 'into', 'your', 'you', 'are',
        'our', 'will', 'have', 'has', 'had', 'was', 'were', 'but', 'not', 'all', 'any',
        'can', 'able', 'about', 'over', 'under', 'work', 'team', 'role', 'job', 'plus',
        'years', 'year', 'using', 'build', 'built', 'strong', 'good', 'great', 'high',
    ]);

    return text
        .split(/[^a-z0-9+#.]+/g)
        .map((token) => token.trim())
        .filter((token) => token.length >= 3 && !stopWords.has(token));
}

function initSavedPreset() {
    const saveBtn = document.getElementById('saveCvPreset');
    const loadBtn = document.getElementById('loadCvPreset');
    const clearBtn = document.getElementById('clearCvPreset');
    const form = document.getElementById('cvBuilderForm');

    if (!saveBtn || !loadBtn || !clearBtn || !form) {
        return;
    }

    const fields = [
        'template_key',
        'cv_format',
        'full_name',
        'headline',
        'email',
        'phone',
        'location',
        'linkedin',
        'portfolio',
        'summary',
        'skills',
        'experience',
        'education',
        'certifications',
        'projects',
        'job_description',
    ];

    saveBtn.addEventListener('click', () => {
        syncExperienceText();
        syncProjectText();
        syncEducationText();
        syncCertificationText();

        const data = {};
        fields.forEach((id) => {
            const el = document.getElementById(id);
            if (!el) {
                return;
            }
            data[id] = el.value;
        });

        localStorage.setItem('cv_builder_preset', JSON.stringify(data));
        saveBtn.textContent = 'Saved';
        setTimeout(() => {
            saveBtn.textContent = 'Save';
        }, 900);
    });

    loadBtn.addEventListener('click', () => {
        const raw = localStorage.getItem('cv_builder_preset');
        if (!raw) {
            return;
        }

        const data = JSON.parse(raw);
        fields.forEach((id) => {
            if (typeof data[id] === 'undefined') {
                return;
            }
            setValue(id, data[id]);
        });

        if (data.experience) {
            seedExperienceFromText(data.experience);
            syncExperienceText();
        }
        if (typeof data.projects !== 'undefined') {
            seedProjectFromText(data.projects || '');
            syncProjectText();
        }
        if (typeof data.education !== 'undefined') {
            seedEducationFromText(data.education || '');
            syncEducationText();
        }
        if (typeof data.certifications !== 'undefined') {
            seedCertificationFromText(data.certifications || '');
            syncCertificationText();
        }

        updateAtsMatch();
    });

    clearBtn.addEventListener('click', () => {
        localStorage.removeItem('cv_builder_preset');
    });
}

function initEducationBuilder() {
    const container = document.getElementById('educationItems');
    const addBtn = document.getElementById('addEducationItem');
    const hiddenEducation = document.getElementById('education');
    if (!container || !addBtn || !hiddenEducation) {
        return;
    }

    const oldEducation = (container.dataset.oldEducation || hiddenEducation.value || '').trim();
    if (oldEducation) {
        seedEducationFromText(oldEducation);
    } else {
        addEducationItem();
    }

    addBtn.addEventListener('click', () => {
        addEducationItem();
        syncEducationText();
    });

    container.addEventListener('input', () => {
        syncEducationText();
    });

    container.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-education-item');
        if (!removeBtn) {
            return;
        }

        const card = removeBtn.closest('.cv-education-item');
        if (card) {
            card.remove();
        }

        if (!container.querySelector('.cv-education-item')) {
            addEducationItem();
        }

        syncEducationText();
    });

    syncEducationText();
}

function seedEducationFromText(text) {
    const container = document.getElementById('educationItems');
    if (!container) {
        return;
    }

    container.innerHTML = '';
    const rawLines = text.split(/\r\n|\r|\n/).map((item) => item.trim());
    const blocks = [];
    let current = [];

    rawLines.forEach((line) => {
        if (!line) {
            if (current.length) {
                blocks.push(current);
                current = [];
            }
            return;
        }
        current.push(line);
    });
    if (current.length) {
        blocks.push(current);
    }

    if (!blocks.length) {
        addEducationItem();
        return;
    }

    blocks.forEach((block) => {
        const parsed = parseEducationBlock(block);
        addEducationItem(parsed);
    });
}

function parseEducationBlock(lines) {
    const result = { title: '', institute: '', score: '', date: '' };
    if (!lines.length) {
        return result;
    }

    const first = lines[0].replace(/^-+\s*/, '');
    if (first.includes('||')) {
        const parts = first.split('||').map((item) => item.trim()).filter(Boolean);
        if (parts.length >= 4) {
            result.title = parts[0] || '';
            result.institute = parts[1] || '';
            result.score = parts[2] || '';
            result.date = parts[3] || '';
            return result;
        }
        result.title = parts[0] || '';
        result.date = parts[1] || '';
    } else {
        result.title = first;
    }

    if (lines[1]) {
        const second = lines[1].replace(/^-+\s*/, '');
        const chunks = second.split('|').map((item) => item.trim()).filter(Boolean);
        result.institute = chunks[0] || second;
        if (chunks[1]) {
            result.score = chunks[1];
        }
    }

    return result;
}

function addEducationItem(data = {}) {
    const container = document.getElementById('educationItems');
    if (!container) {
        return;
    }

    const card = document.createElement('div');
    card.className = 'cv-education-item mb-3';
    card.innerHTML = `
        <div class="row g-2">
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Title</div>
            </div>
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Institute</div>
            </div>
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Score</div>
            </div>
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Date</div>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control edu-title" placeholder="Title" value="${escapeHtml(data.title || '')}">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control edu-institute" placeholder="Institute" value="${escapeHtml(data.institute || '')}">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control edu-score" placeholder="Score" value="${escapeHtml(data.score || '')}">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control edu-date" placeholder="Date" value="${escapeHtml(data.date || '')}">
            </div>
            <div class="col-12 text-end">
                <button type="button" class="btn btn-outline-light btn-sm remove-education-item" title="Remove">Remove</button>
            </div>
        </div>
    `;

    container.appendChild(card);
}

function syncEducationText() {
    const hiddenEducation = document.getElementById('education');
    const items = document.querySelectorAll('.cv-education-item');
    if (!hiddenEducation || !items.length) {
        return;
    }

    const lines = [];
    items.forEach((item) => {
        const title = item.querySelector('.edu-title')?.value.trim() || '';
        const date = item.querySelector('.edu-date')?.value.trim() || '';
        const institute = item.querySelector('.edu-institute')?.value.trim() || '';
        const score = item.querySelector('.edu-score')?.value.trim() || '';

        const row = [title, institute, score, date].map((v) => (v || '').trim());
        if (row.some(Boolean)) {
            lines.push(row.join(' || '));
        }
        lines.push('');
    });

    hiddenEducation.value = lines.join('\n').trim();
}

function initCertificationBuilder() {
    const container = document.getElementById('certificationItems');
    const addBtn = document.getElementById('addCertificationItem');
    const hiddenCerts = document.getElementById('certifications');
    if (!container || !addBtn || !hiddenCerts) {
        return;
    }

    const oldCerts = (container.dataset.oldCertifications || hiddenCerts.value || '').trim();
    if (oldCerts) {
        seedCertificationFromText(oldCerts);
    } else {
        addCertificationItem();
    }

    addBtn.addEventListener('click', () => {
        addCertificationItem();
        syncCertificationText();
    });

    container.addEventListener('input', () => {
        syncCertificationText();
    });

    container.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-cert-item');
        if (!removeBtn) {
            return;
        }

        const card = removeBtn.closest('.cv-cert-item');
        if (card) {
            card.remove();
        }

        if (!container.querySelector('.cv-cert-item')) {
            addCertificationItem();
        }

        syncCertificationText();
    });

    syncCertificationText();
}

function seedCertificationFromText(text) {
    const container = document.getElementById('certificationItems');
    if (!container) {
        return;
    }

    container.innerHTML = '';
    const rawLines = text.split(/\r\n|\r|\n/).map((item) => item.trim());
    const blocks = [];
    let current = [];

    rawLines.forEach((line) => {
        if (!line) {
            if (current.length) {
                blocks.push(current);
                current = [];
            }
            return;
        }
        current.push(line);
    });
    if (current.length) {
        blocks.push(current);
    }

    if (!blocks.length) {
        addCertificationItem();
        return;
    }

    blocks.forEach((block) => {
        const parsed = parseEducationBlock(block);
        addCertificationItem(parsed);
    });
}

function addCertificationItem(data = {}) {
    const container = document.getElementById('certificationItems');
    if (!container) {
        return;
    }

    const card = document.createElement('div');
    card.className = 'cv-cert-item mb-3';
    card.innerHTML = `
        <div class="row g-2">
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Title</div>
            </div>
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Institute</div>
            </div>
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Score</div>
            </div>
            <div class="col-md-3">
                <div class="small text-uppercase text-muted fw-semibold">Date</div>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control cert-title" placeholder="Title" value="${escapeHtml(data.title || '')}">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control cert-institute" placeholder="Institute" value="${escapeHtml(data.institute || '')}">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control cert-score" placeholder="Score" value="${escapeHtml(data.score || '')}">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control cert-date" placeholder="Date" value="${escapeHtml(data.date || '')}">
            </div>
            <div class="col-12 text-end">
                <button type="button" class="btn btn-outline-light btn-sm remove-cert-item" title="Remove">Remove</button>
            </div>
        </div>
    `;

    container.appendChild(card);
}

function syncCertificationText() {
    const hiddenCerts = document.getElementById('certifications');
    const items = document.querySelectorAll('.cv-cert-item');
    if (!hiddenCerts || !items.length) {
        return;
    }

    const lines = [];
    items.forEach((item) => {
        const title = item.querySelector('.cert-title')?.value.trim() || '';
        const institute = item.querySelector('.cert-institute')?.value.trim() || '';
        const score = item.querySelector('.cert-score')?.value.trim() || '';
        const date = item.querySelector('.cert-date')?.value.trim() || '';

        const row = [title, institute, score, date].map((v) => (v || '').trim());
        if (row.some(Boolean)) {
            lines.push(row.join(' || '));
        }
        lines.push('');
    });

    hiddenCerts.value = lines.join('\n').trim();
}

function setValue(id, value) {
    const el = document.getElementById(id);
    if (!el) {
        return;
    }
    el.value = value;
    el.dispatchEvent(new Event('input', { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function initProjectBuilder() {
    const container = document.getElementById('projectItems');
    const addBtn = document.getElementById('addProjectItem');
    const hiddenProjects = document.getElementById('projects');
    if (!container || !addBtn || !hiddenProjects) {
        return;
    }

    const oldProjects = (container.dataset.oldProjects || hiddenProjects.value || '').trim();
    if (oldProjects) {
        seedProjectFromText(oldProjects);
    } else {
        addProjectItem();
    }

    addBtn.addEventListener('click', () => {
        addProjectItem();
        syncProjectText();
    });

    container.addEventListener('input', () => {
        syncProjectText();
        updateAtsMatch();
    });

    container.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-project-item');
        if (!removeBtn) {
            return;
        }

        const card = removeBtn.closest('.cv-project-item');
        if (card) {
            card.remove();
        }

        if (!container.querySelector('.cv-project-item')) {
            addProjectItem();
        }

        syncProjectText();
        updateAtsMatch();
    });

    syncProjectText();
}

function seedProjectFromText(text) {
    const container = document.getElementById('projectItems');
    if (!container) {
        return;
    }

    container.innerHTML = '';
    const rawLines = text.split(/\r\n|\r|\n/).map((item) => item.trim());
    const blocks = [];
    let current = [];

    rawLines.forEach((line) => {
        if (!line) {
            if (current.length) {
                blocks.push(current);
                current = [];
            }
            return;
        }
        current.push(line);
    });
    if (current.length) {
        blocks.push(current);
    }

    if (!blocks.length) {
        addProjectItem();
        return;
    }

    blocks.forEach((block) => {
        const parsed = parseProjectBlock(block);
        addProjectItem(parsed);
    });
}

function parseProjectBlock(lines) {
    const result = { projectName: '', title: '', duration: '', description: '' };

    if (!lines.length) {
        return result;
    }

    const firstLine = lines[0].replace(/^-+\s*/, '');
    if (firstLine.includes('||')) {
        const parts = firstLine.split('||').map((item) => item.trim());
        result.projectName = parts[0] || '';
        result.duration = parts[1] || '';
    } else {
        result.projectName = firstLine;
    }

    if (lines[1]) {
        const second = lines[1].replace(/^-+\s*/, '');
        if (!result.duration && second.includes('|')) {
            const chunks = second.split('|').map((item) => item.trim()).filter(Boolean);
            result.title = chunks[0] || '';
            result.duration = chunks[1] || '';
        } else {
            result.title = second;
        }
    }

    if (lines[2]) {
        result.description = lines.slice(2).join(' ').replace(/^description\s*:\s*/i, '').trim();
    }

    return result;
}

function addProjectItem(data = {}) {
    const container = document.getElementById('projectItems');
    if (!container) {
        return;
    }

    const card = document.createElement('div');
    card.className = 'cv-project-item mb-3';
    card.innerHTML = `
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" class="form-control project-name" placeholder="Project Name" value="${escapeHtml(data.projectName || '')}">
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control project-duration" placeholder="Duration (e.g. Jul 2025)" value="${escapeHtml(data.duration || '')}">
            </div>
            <div class="col-12">
                <input type="text" class="form-control project-title" placeholder="Project Title" value="${escapeHtml(data.title || '')}">
            </div>
            <div class="col-12">
                <textarea class="form-control project-description" rows="2" placeholder="Project detail / description">${escapeHtml(data.description || '')}</textarea>
            </div>
            <div class="col-12 text-end">
                <button type="button" class="btn btn-outline-light btn-sm remove-project-item" title="Remove">Remove</button>
            </div>
        </div>
    `;

    container.appendChild(card);
}

function syncProjectText() {
    const hiddenProjects = document.getElementById('projects');
    const items = document.querySelectorAll('.cv-project-item');
    if (!hiddenProjects || !items.length) {
        return;
    }

    const lines = [];
    items.forEach((item) => {
        const projectName = item.querySelector('.project-name')?.value.trim() || '';
        const title = item.querySelector('.project-title')?.value.trim() || '';
        const duration = item.querySelector('.project-duration')?.value.trim() || '';
        const description = item.querySelector('.project-description')?.value.trim() || '';

        if (projectName) {
            lines.push(duration ? `${projectName} || ${duration}` : projectName);
        }

        if (title) {
            lines.push(title);
        }

        if (description) {
            lines.push(description);
        }

        lines.push('');
    });

    hiddenProjects.value = lines.join('\n').trim();
}

function initProfileImagePreview() {
    const input = document.getElementById('profile_image');
    const preview = document.getElementById('profileImagePreview');
    const hint = document.getElementById('profileImageHint');
    if (!input || !preview || !hint) {
        return;
    }

    input.addEventListener('change', () => {
        const file = input.files && input.files[0];
        if (!file) {
            preview.classList.add('d-none');
            preview.src = '';
            hint.textContent = 'No image selected';
            return;
        }

        const isJpeg = /image\/jpeg/.test(file.type) || /\.(jpe?g)$/i.test(file.name);
        if (!isJpeg) {
            preview.classList.add('d-none');
            preview.src = '';
            hint.textContent = 'Only JPG/JPEG is supported for PDF image.';
            return;
        }

        const reader = new FileReader();
        reader.onload = () => {
            preview.src = String(reader.result || '');
            preview.classList.remove('d-none');
            hint.textContent = file.name;
        };
        reader.readAsDataURL(file);
    });
}
