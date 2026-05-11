/* ============================================================
   UniSchedule — Main JavaScript
   Vanilla ES6, modular structure
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {
    NavModule.init();
    FlashModule.init();
    ValidationModule.init();
    ModalModule.init();
    TabModule.init();
    BookingModule.init();
    CounterModule.init();
    DropdownModule.init();
    PasswordModule.init();
});

/* ── Navigation ─────────────────────────────────────────────── */
const NavModule = {
    init() {
        const toggle = document.getElementById('navToggle');
        const menu   = document.getElementById('navMenu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('open');
            toggle.classList.toggle('active', isOpen);
            toggle.setAttribute('aria-expanded', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.remove('open');
                toggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        // Close on resize to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                menu.classList.remove('open');
                toggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        // Highlight active nav link
        const current = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && href === current) link.classList.add('active');
        });
    }
};

/* ── User Dropdown ──────────────────────────────────────────── */
const DropdownModule = {
    init() {
        const btn  = document.getElementById('userDropBtn');
        const drop = document.querySelector('.nav-dropdown');
        if (!btn || !drop) return;

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            drop.classList.toggle('open');
        });

        document.addEventListener('click', () => {
            drop.classList.remove('open');
        });
    }
};

/* ── Flash Message Auto-dismiss ─────────────────────────────── */
const FlashModule = {
    init() {
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity .4s ease, max-height .4s ease';
                alert.style.opacity = '0';
                alert.style.maxHeight = '0';
                alert.style.overflow = 'hidden';
                setTimeout(() => alert.remove(), 400);
            }, 5000);
        });
    }
};

/* ── Form Validation ────────────────────────────────────────── */
const ValidationModule = {
    init() {
        this.initLoginForm();
        this.initRegisterForm();
        this.initBookingForm();
        this.initSlotForm();
        this.initStaffForm();
        this.initServiceForm();
    },

    showError(input, message) {
        this.clearError(input);
        input.classList.add('is-invalid');
        const err = document.createElement('div');
        err.className = 'form-error';
        err.innerHTML = `<i class="fa fa-exclamation-circle"></i> ${message}`;
        input.parentNode.appendChild(err);
    },

    clearError(input) {
        input.classList.remove('is-invalid', 'is-valid');
        const existing = input.parentNode.querySelector('.form-error');
        if (existing) existing.remove();
    },

    markValid(input) {
        this.clearError(input);
        input.classList.add('is-valid');
    },

    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    },

    initLoginForm() {
        const form = document.getElementById('loginForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            let valid = true;
            const email    = form.querySelector('#email');
            const password = form.querySelector('#password');

            if (!email.value.trim()) {
                this.showError(email, 'Email is required.');
                valid = false;
            } else if (!this.isValidEmail(email.value.trim())) {
                this.showError(email, 'Please enter a valid email address.');
                valid = false;
            } else {
                this.markValid(email);
            }

            if (!password.value) {
                this.showError(password, 'Password is required.');
                valid = false;
            } else {
                this.markValid(password);
            }

            if (!valid) e.preventDefault();
        });
    },

    initRegisterForm() {
        const form = document.getElementById('registerForm');
        if (!form) return;

        const pass    = form.querySelector('#password');
        const confirm = form.querySelector('#confirm_password');

        // Live password match feedback
        if (pass && confirm) {
            const check = () => {
                if (!confirm.value) return;
                if (pass.value !== confirm.value) {
                    this.showError(confirm, 'Passwords do not match.');
                } else {
                    this.markValid(confirm);
                }
            };
            pass.addEventListener('input', check);
            confirm.addEventListener('input', check);
        }

        form.addEventListener('submit', (e) => {
            let valid = true;

            const full_name  = form.querySelector('#full_name');
            const email      = form.querySelector('#email');
            const studentId  = form.querySelector('#student_id');
            const role       = form.querySelector('[name="role"]:checked');

            if (!full_name.value.trim()) {
                this.showError(full_name, 'Full name is required.');
                valid = false;
            } else if (full_name.value.trim().length < 3) {
                this.showError(full_name, 'Name must be at least 3 characters.');
                valid = false;
            } else {
                this.markValid(full_name);
            }

            if (!email.value.trim()) {
                this.showError(email, 'Email is required.');
                valid = false;
            } else if (!this.isValidEmail(email.value.trim())) {
                this.showError(email, 'Please enter a valid email address.');
                valid = false;
            } else {
                this.markValid(email);
            }

            if (studentId && studentId.offsetParent !== null) {
                if (!studentId.value.trim()) {
                    this.showError(studentId, 'Student ID is required.');
                    valid = false;
                } else if (!/^[A-Z0-9]{5,20}$/i.test(studentId.value.trim())) {
                    this.showError(studentId, 'Invalid Student ID format.');
                    valid = false;
                } else {
                    this.markValid(studentId);
                }
            }

            if (!pass.value) {
                this.showError(pass, 'Password is required.');
                valid = false;
            } else if (pass.value.length < 6) {
                this.showError(pass, 'Password must be at least 6 characters.');
                valid = false;
            } else {
                this.markValid(pass);
            }

            if (confirm && pass.value !== confirm.value) {
                this.showError(confirm, 'Passwords do not match.');
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    },

    initBookingForm() {
        const form = document.getElementById('bookingForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            let valid = true;
            const slotInputs = form.querySelectorAll('input[name="slot_id"]');
            const selected   = Array.from(slotInputs).some(r => r.checked);

            const slotError = form.querySelector('#slotError');
            if (!selected) {
                if (slotError) slotError.style.display = 'flex';
                valid = false;
            } else {
                if (slotError) slotError.style.display = 'none';
            }

            if (!valid) e.preventDefault();
        });
    },

    initSlotForm() {
        const form = document.getElementById('addSlotForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            let valid = true;
            const date = form.querySelector('#slot_date');
            const time = form.querySelector('#slot_time');

            if (!date.value) {
                this.showError(date, 'Date is required.');
                valid = false;
            } else {
                const selected = new Date(date.value);
                const today    = new Date();
                today.setHours(0,0,0,0);
                if (selected < today) {
                    this.showError(date, 'Date cannot be in the past.');
                    valid = false;
                } else {
                    this.markValid(date);
                }
            }

            if (!time.value) {
                this.showError(time, 'Time is required.');
                valid = false;
            } else {
                this.markValid(time);
            }

            if (!valid) e.preventDefault();
        });
    },

    initStaffForm() {
        const form = document.getElementById('addStaffForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            let valid = true;
            ['staff_name','staff_department','staff_email'].forEach(id => {
                const el = form.querySelector('#' + id);
                if (!el) return;
                if (!el.value.trim()) {
                    this.showError(el, 'This field is required.');
                    valid = false;
                } else {
                    this.markValid(el);
                }
            });
            const email = form.querySelector('#staff_email');
            if (email && email.value.trim() && !this.isValidEmail(email.value.trim())) {
                this.showError(email, 'Please enter a valid email.');
                valid = false;
            }
            if (!valid) e.preventDefault();
        });
    },

    initServiceForm() {
        const form = document.getElementById('addServiceForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            const el = form.querySelector('#service_name');
            if (!el.value.trim()) {
                this.showError(el, 'Service name is required.');
                e.preventDefault();
            } else {
                this.markValid(el);
            }
        });
    }
};

/* ── Password visibility & strength ────────────────────────── */
const PasswordModule = {
    init() {
        // Toggle visibility
        document.querySelectorAll('.password-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.closest('.input-group').querySelector('input');
                if (!input) return;
                const isText = input.type === 'text';
                input.type = isText ? 'password' : 'text';
                btn.querySelector('i').className = isText ? 'fa fa-eye' : 'fa fa-eye-slash';
            });
        });

        // Strength meter
        const passInput = document.getElementById('password');
        const fill      = document.querySelector('.strength-fill');
        const label     = document.querySelector('.strength-text');
        if (!passInput || !fill || !label) return;

        passInput.addEventListener('input', () => {
            const score = this.scorePassword(passInput.value);
            const pct   = (score / 4) * 100;
            fill.style.width = pct + '%';
            const levels = [
                { color: '#ef4444', text: 'Too weak' },
                { color: '#f59e0b', text: 'Weak' },
                { color: '#3b82f6', text: 'Fair' },
                { color: '#10b981', text: 'Strong' },
                { color: '#059669', text: 'Very strong' },
            ];
            const lvl = levels[Math.min(score, 4)];
            fill.style.background = lvl.color;
            label.textContent = passInput.value ? lvl.text : '';
            label.style.color = lvl.color;
        });
    },

    scorePassword(pass) {
        let score = 0;
        if (pass.length >= 6)   score++;
        if (pass.length >= 10)  score++;
        if (/[A-Z]/.test(pass) && /[a-z]/.test(pass)) score++;
        if (/\d/.test(pass))    score++;
        if (/[^A-Za-z0-9]/.test(pass)) score++;
        return Math.min(score, 4);
    }
};

/* ── Confirmation Modal ─────────────────────────────────────── */
const ModalModule = {
    overlay: null,
    confirmCallback: null,

    init() {
        this.overlay = document.getElementById('confirmModal');
        if (!this.overlay) return;

        document.getElementById('modalConfirmBtn')?.addEventListener('click', () => {
            const cb = this.confirmCallback; // save before close() nulls it
            this.close();
            if (cb) cb();
        });

        document.getElementById('modalCancelBtn')?.addEventListener('click', () => this.close());
        document.getElementById('modalCloseBtn')?.addEventListener('click', () => this.close());
        this.overlay.addEventListener('click', (e) => {
            if (e.target === this.overlay) this.close();
        });

        // Wire all delete / cancel buttons
        document.querySelectorAll('[data-confirm]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const msg    = btn.dataset.confirm || 'Are you sure?';
                const form   = btn.closest('form');
                const href   = btn.dataset.href;

                this.show(msg, () => {
                    if (form) form.submit();
                    else if (href) window.location.href = href;
                });
            });
        });
    },

    show(message, callback) {
        const msgEl = document.getElementById('modalMessage');
        if (msgEl) msgEl.textContent = message;
        this.confirmCallback = callback;
        this.overlay?.classList.add('active');
    },

    close() {
        this.overlay?.classList.remove('active');
        this.confirmCallback = null;
    }
};

/* ── Admin Tabs ─────────────────────────────────────────────── */
const TabModule = {
    init() {
        const tabBtns   = document.querySelectorAll('.tab-btn');
        const tabPanels = document.querySelectorAll('.tab-panel');
        if (!tabBtns.length) return;

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                tabBtns.forEach(b => b.classList.remove('active'));
                tabPanels.forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                const panel = document.getElementById('tab-' + target);
                if (panel) panel.classList.add('active');

                // Persist active tab in URL hash
                history.replaceState(null, '', '#' + target);
            });
        });

        // Restore active tab from hash
        const hash = window.location.hash.replace('#', '');
        if (hash) {
            const target = document.querySelector(`[data-tab="${hash}"]`);
            if (target) target.click();
        }
    }
};

/* ── Booking: two-step dynamic loading (dates → slots) ─────── */
const BookingModule = {
    init() {
        const staffSelect = document.getElementById('staff_id');
        if (!staffSelect) return;
        staffSelect.addEventListener('change', () => BookingModule.loadDates());
        BookingModule.wireDateButtons();
    },

    setWizardStep(step) {
        for (let i = 1; i <= 4; i++) {
            const el = document.getElementById('wiz-' + i);
            if (!el) continue;
            el.classList.remove('active', 'done');
            if (i < step) {
                el.classList.add('done');
                const icon = el.querySelector('.wizard-dot i');
                if (icon) icon.className = 'fa fa-check';
            } else if (i === step) {
                el.classList.add('active');
            }
        }
    },

    loadDates() {
        const staffSelect = document.getElementById('staff_id');
        const dateGroup   = document.getElementById('dateGroup');
        const dateSection = document.getElementById('dateSection');
        const slotSection = document.getElementById('slotSection');
        const bookingCard = document.getElementById('bookingCard');
        const staffId     = staffSelect ? staffSelect.value : '';

        if (!staffId) {
            if (dateGroup)   dateGroup.style.display   = 'none';
            if (bookingCard) bookingCard.style.display = 'none';
            if (slotSection) slotSection.innerHTML     = '';
            BookingModule.setWizardStep(1);
            return;
        }

        if (dateGroup)   dateGroup.style.display   = '';
        if (bookingCard) bookingCard.style.display = 'none';
        if (slotSection) slotSection.innerHTML     = '';
        dateSection.innerHTML = '<p class="text-muted"><i class="fa fa-spinner fa-spin"></i> Loading available dates...</p>';
        BookingModule.setWizardStep(2);

        fetch(`booking.php?api=dates&staff_id=${encodeURIComponent(staffId)}`)
            .then(r => r.json())
            .then(dates => {
                if (!dates.length) {
                    dateSection.innerHTML = '<div class="empty-state" style="padding:1rem 0;"><i class="fa fa-calendar-times"></i><p>No available dates for this staff member right now.</p></div>';
                    return;
                }
                BookingModule.renderDates(dates, null);
            })
            .catch(() => {
                dateSection.innerHTML = '<p class="form-error"><i class="fa fa-exclamation-circle"></i> Failed to load dates. Please try again.</p>';
            });
    },

    renderDates(dates, selectedDate) {
        const dateSection = document.getElementById('dateSection');
        let html = '<div class="date-grid">';
        dates.forEach(d => {
            const dt      = new Date(d + 'T00:00:00');
            const dayName = dt.toLocaleDateString('en-US', { weekday: 'short' });
            const dayNum  = dt.getDate();
            const month   = dt.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
            html += `<button type="button" class="date-option${d === selectedDate ? ' selected' : ''}" data-date="${d}">
                        <div class="date-day">${dayName}</div>
                        <div class="date-num">${dayNum}</div>
                        <div class="date-month">${month}</div>
                     </button>`;
        });
        html += '</div>';
        dateSection.innerHTML = html;
        BookingModule.wireDateButtons();
        if (selectedDate) {
            BookingModule.setWizardStep(3);
            BookingModule.loadSlots(document.getElementById('staff_id').value, selectedDate);
        }
    },

    wireDateButtons() {
        const dateSection = document.getElementById('dateSection');
        if (!dateSection) return;
        dateSection.querySelectorAll('.date-option').forEach(btn => {
            btn.addEventListener('click', () => {
                dateSection.querySelectorAll('.date-option').forEach(b => b.classList.remove('selected'));
                btn.classList.add('selected');
                BookingModule.setWizardStep(3);
                const staffId = document.getElementById('staff_id').value;
                BookingModule.loadSlots(staffId, btn.dataset.date);
            });
        });
        const preSelected = dateSection.querySelector('.date-option.selected');
        if (preSelected) {
            BookingModule.setWizardStep(3);
            const staffId = document.getElementById('staff_id').value;
            BookingModule.loadSlots(staffId, preSelected.dataset.date);
        }
    },

    loadSlots(staffId, date) {
        const slotSection = document.getElementById('slotSection');
        const bookingCard = document.getElementById('bookingCard');
        if (!slotSection || !staffId || !date) return;

        if (bookingCard) bookingCard.style.display = '';
        slotSection.innerHTML = '<p class="text-muted"><i class="fa fa-spinner fa-spin"></i> Loading available slots...</p>';

        fetch(`booking.php?api=slots&staff_id=${encodeURIComponent(staffId)}&date=${encodeURIComponent(date)}`)
            .then(r => r.json())
            .then(slots => {
                if (!slots.length) {
                    slotSection.innerHTML = '<div class="empty-state"><i class="fa fa-calendar-times"></i><h4>No Available Slots</h4><p>No open slots on this date. Select a different date.</p></div>';
                    return;
                }
                let html = '<div class="slot-grid">';
                slots.forEach(s => {
                    const time = new Date('1970-01-01T' + s.slot_time)
                        .toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    html += `<label class="slot-option" data-slot="${s.id}">
                                <input type="radio" name="slot_id" value="${s.id}" required>
                                <div class="slot-time">${time}</div>
                                <div class="slot-status"><i class="fa fa-check-circle"></i> Available</div>
                             </label>`;
                });
                html += '</div>';
                slotSection.innerHTML = html;
                slotSection.querySelectorAll('.slot-option').forEach(opt => {
                    opt.addEventListener('click', () => {
                        slotSection.querySelectorAll('.slot-option').forEach(o => o.classList.remove('selected'));
                        opt.classList.add('selected');
                        opt.querySelector('input').checked = true;
                        BookingModule.setWizardStep(4);
                    });
                });
            })
            .catch(() => {
                slotSection.innerHTML = '<p class="form-error"><i class="fa fa-exclamation-circle"></i> Failed to load slots. Please try again.</p>';
            });
    }
};

/* ── Animated stat counters ─────────────────────────────────── */
const CounterModule = {
    init() {
        const counters = document.querySelectorAll('[data-count]');
        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el     = entry.target;
                const target = parseInt(el.dataset.count, 10);
                const dur    = 1500;
                const start  = performance.now();

                const step = (now) => {
                    const elapsed = now - start;
                    const progress = Math.min(elapsed / dur, 1);
                    const ease = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.floor(ease * target).toLocaleString();
                    if (progress < 1) requestAnimationFrame(step);
                    else el.textContent = target.toLocaleString() + (el.dataset.suffix || '');
                };
                requestAnimationFrame(step);
                observer.unobserve(el);
            });
        }, { threshold: 0.5 });

        counters.forEach(c => observer.observe(c));
    }
};

/* ── Role toggle on registration ────────────────────────────── */
const roleTabs = document.querySelectorAll('.role-tab');
const studentIdGroup = document.getElementById('studentIdGroup');

roleTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        roleTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const roleInput = document.querySelector('input[name="role"]');
        if (roleInput) roleInput.value = tab.dataset.role;
        if (studentIdGroup) {
            studentIdGroup.style.display = tab.dataset.role === 'student' ? 'block' : 'none';
        }
    });
});
