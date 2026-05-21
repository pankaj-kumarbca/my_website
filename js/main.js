/**
 * Citizen Voice System – Main JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {

    // ── Animate elements on scroll ──────────────────────
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

    // ── Auto-dismiss alerts after 5 seconds ─────────────
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // ── File upload preview ─────────────────────────────
    const fileInput = document.getElementById('complaintFiles');
    const previewArea = document.getElementById('filePreview');
    if (fileInput && previewArea) {
        fileInput.addEventListener('change', () => {
            previewArea.innerHTML = '';
            [...fileInput.files].forEach(file => {
                const div = document.createElement('div');
                div.className = 'badge bg-light text-dark me-2 mb-2 p-2';
                div.innerHTML = `<i class="bi bi-file-earmark"></i> ${file.name} <small class="text-muted">(${(file.size / 1024).toFixed(1)} KB)</small>`;
                previewArea.appendChild(div);
            });
        });
    }

    // ── Character counter for textareas ─────────────────
    document.querySelectorAll('textarea[maxlength]').forEach(ta => {
        const max = ta.getAttribute('maxlength');
        const counter = document.createElement('small');
        counter.className = 'text-muted';
        counter.textContent = `0 / ${max}`;
        ta.parentNode.appendChild(counter);
        ta.addEventListener('input', () => {
            counter.textContent = `${ta.value.length} / ${max}`;
        });
    });

    // ── Notification polling (simplified) ───────────────
    const notifBell = document.getElementById('notifBell');
    const notifCount = document.getElementById('notifCount');
    const notifList = document.getElementById('notifList');

    async function loadNotifications() {
        try {
            const res = await fetch('api/notifications.php');
            if (!res.ok) return;
            const data = await res.json();
            if (data.unread > 0) {
                notifCount.textContent = data.unread;
                notifCount.classList.remove('d-none');
            } else {
                notifCount.classList.add('d-none');
            }
            if (data.notifications && data.notifications.length) {
                notifList.innerHTML = '<li class="dropdown-header">Notifications</li><li><hr class="dropdown-divider"></li>';
                data.notifications.forEach(n => {
                    const li = document.createElement('li');
                    li.innerHTML = `<a class="dropdown-item small ${n.is_read ? '' : 'fw-bold'}" href="notifications.php?mark=${n.id}">
                        <i class="bi ${getNotifIcon(n.type)} me-2"></i>${n.title}
                        <br><small class="text-muted">${n.time_ago}</small>
                    </a>`;
                    notifList.appendChild(li);
                });
            }
        } catch (e) { /* silently fail */ }
    }

    function getNotifIcon(type) {
        const icons = {
            status_change: 'bi-arrow-repeat',
            admin_response: 'bi-chat-dots',
            resolved: 'bi-check-circle',
            info: 'bi-info-circle'
        };
        return icons[type] || 'bi-bell';
    }

    if (notifBell) {
        loadNotifications();
        setInterval(loadNotifications, 30000);
    }

    // ── Complaint search / filter ───────────────────────
    const searchInput = document.getElementById('complaintSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('.complaint-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    // ── Vote buttons (Ideas) ────────────────────────────
    document.querySelectorAll('.vote-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const ideaId = this.dataset.idea;
            const voteType = this.dataset.vote;
            try {
                const res = await fetch('api/vote.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ idea_id: ideaId, vote_type: voteType })
                });
                const data = await res.json();
                if (data.success) {
                    const card = this.closest('.idea-card');
                    card.querySelector('.like-count').textContent = data.likes;
                    card.querySelector('.dislike-count').textContent = data.dislikes;

                    card.querySelectorAll('.vote-btn').forEach(b => {
                        b.classList.remove('active-like', 'active-dislike');
                    });
                    if (data.user_vote === 'like') {
                        card.querySelector('[data-vote="like"]').classList.add('active-like');
                    } else if (data.user_vote === 'dislike') {
                        card.querySelector('[data-vote="dislike"]').classList.add('active-dislike');
                    }
                }
            } catch (e) { /* silently fail */ }
        });
    });
});
