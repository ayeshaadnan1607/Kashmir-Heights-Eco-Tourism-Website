const PACKAGES_DATA = [
    {
        id: 1,
        title: 'Ratti Gali Glacial Lake Zero-Waste Trek',
        region: 'Neelum Valley',
        duration: 5,
        difficulty: 'Moderate',
        pricePkr: 68000,
        carbonKg: 145,
        summary: 'Five-day guided alpine trek to the glacial waters of Ratti Gali Lake with solar eco-lodge stays and reforestation offsets.',
        itinerary: 'Day 1: Arrival in Keran & Eco-Briefing | Day 2: Dowarian to Base Camp | Day 3: Ratti Gali Lake | Day 4: Flora Trail | Day 5: Departure.',
        image: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=80'
    },
    {
        id: 2,
        title: 'Leepa Valley Cultural & Terraced Farm Immersion',
        region: 'Leepa Valley',
        duration: 4,
        difficulty: 'Easy',
        pricePkr: 52000,
        carbonKg: 110,
        summary: 'Slow-travel cultural immersion staying in heritage walnut-wood homes, harvesting organic apples, and supporting local weavers.',
        itinerary: 'Day 1: Muzaffarabad to Reshian | Day 2: Chananian Pine Forest | Day 3: Red Rice Terraces & Looms | Day 4: Return.',
        image: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80'
    },
    {
        id: 3,
        title: 'Machiara Wildlife & Toli Pir Ridge Expedition',
        region: 'Machiara & Poonch',
        duration: 6,
        difficulty: 'Challenging',
        pricePkr: 84000,
        carbonKg: 180,
        summary: 'Biodiversity expedition tracking rare Himalayan pheasants in Machiara National Park followed by ridge hikes at Toli Pir.',
        itinerary: 'Day 1: Machiara Entry | Day 2-3: Dawn Birdwatching | Day 4: Rawalakot | Day 5: Toli Pir Summit | Day 6: Departure.',
        image: 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=800&q=80'
    }
];

function formatPKR(amount) {
    return 'PKR ' + Number(amount).toLocaleString('en-PK');
}

function showWishlistToast(htmlMessage) {
    let toast = document.getElementById('wishlist-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'wishlist-toast';
        toast.className = 'wishlist-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        document.body.appendChild(toast);
    }
    toast.innerHTML = htmlMessage;
    toast.style.display = 'block';
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => {
        toast.style.display = 'none';
    }, 4500);
}

let currentUserState = {
    loggedIn: false,
    userName: '',
    savedIds: []
};

function syncHeartButtonsUI() {
    document.querySelectorAll('.heart-btn').forEach(btn => {
        const pkgId = parseInt(btn.dataset.packageId, 10);
        const isSaved = currentUserState.loggedIn && currentUserState.savedIds.includes(pkgId);
        btn.classList.toggle('saved', isSaved);
        btn.setAttribute('aria-pressed', String(isSaved));
        btn.setAttribute('aria-label', isSaved ? 'Remove package from saved wishlist' : 'Save package to wishlist');
        btn.innerHTML = isSaved ? '&#9829;' : '&#9825;';
        btn.title = currentUserState.loggedIn
            ? (isSaved ? 'Saved in your wishlist (click to remove)' : 'Save package to your wishlist')
            : 'Sign up or sign in to save this package';
    });

    const navAuthLink = document.getElementById('nav-auth-link');
    if (navAuthLink && currentUserState.loggedIn) {
        navAuthLink.href = 'dashboard.php';
        navAuthLink.innerHTML = `&#9829; Wishlist (${currentUserState.savedIds.length})`;
    }
}

async function initAuthAndWishlist() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('logout') === '1') {
        localStorage.removeItem('kh_demo_user');
    } else if (params.get('auth') === '1') {
        const uName = params.get('user') || 'Traveler';
        localStorage.setItem('kh_demo_user', JSON.stringify({ name: uName }));
    }

    try {
        const res = await fetch('api/toggle_favorite.php', { credentials: 'same-origin' });
        if (res.ok) {
            const data = await res.json();
            currentUserState.loggedIn = Boolean(data.logged_in);
            currentUserState.userName = data.user_name || '';
            currentUserState.savedIds = Array.isArray(data.saved_ids) ? data.saved_ids : [];
            syncHeartButtonsUI();
            return;
        }
    } catch (err) {
        // Static file:// preview fallback when PHP server is not running
    }

    const demoUser = JSON.parse(localStorage.getItem('kh_demo_user') || 'null');
    if (demoUser) {
        currentUserState.loggedIn = true;
        currentUserState.userName = demoUser.name;
        currentUserState.savedIds = JSON.parse(localStorage.getItem('kh_saved_ids') || '[]');
    }
    syncHeartButtonsUI();
}

async function handleHeartClick(packageId) {
    if (!currentUserState.loggedIn) {
        showWishlistToast('Please <a href="login.html">sign up or sign in</a> first to save packages using the heart button.');
        return;
    }

    try {
        const res = await fetch('api/toggle_favorite.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({ package_id: packageId })
        });
        if (res.status === 401) {
            showWishlistToast('Please <a href="login.html">sign up or sign in</a> to save packages.');
            return;
        }
        if (res.ok) {
            const data = await res.json();
            currentUserState.savedIds = data.saved_ids || [];
            syncHeartButtonsUI();
            showWishlistToast(`${data.message} <a href="dashboard.php">View Wishlist</a>`);
            return;
        }
    } catch (err) {
        // Static file:// fallback toggle
    }

    const idx = currentUserState.savedIds.indexOf(packageId);
    if (idx >= 0) {
        currentUserState.savedIds.splice(idx, 1);
        showWishlistToast('Package removed from your saved wishlist.');
    } else {
        currentUserState.savedIds.push(packageId);
        showWishlistToast('Package saved to your wishlist! <a href="login.html">Manage Account</a>');
    }
    localStorage.setItem('kh_saved_ids', JSON.stringify(currentUserState.savedIds));
    syncHeartButtonsUI();
}

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.mobile-toggle');
    const nav = document.querySelector('.primary-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            nav.classList.toggle('open');
        });
    }

    // Delegate clicks on all .heart-btn elements (Home & Packages pages)
    document.addEventListener('click', (e) => {
        const heartBtn = e.target.closest('.heart-btn');
        if (heartBtn) {
            e.preventDefault();
            const pkgId = parseInt(heartBtn.dataset.packageId, 10);
            if (pkgId > 0) handleHeartClick(pkgId);
        }
    });

    // Dynamic PKR Package Catalog on packages.html
    const catalogGrid = document.getElementById('packages-catalog-grid');
    const filterForm = document.getElementById('package-filter-form');
    function renderPackages(list) {
        if (!catalogGrid) return;
        if (!list.length) {
            catalogGrid.innerHTML = '<p>No packages match your selected PKR budget or valley filter.</p>';
            return;
        }
        catalogGrid.innerHTML = list.map(pkg => `
            <article class="card">
                <div class="card-media">
                    <img src="${pkg.image}" alt="${pkg.title}">
                    <button type="button" class="heart-btn" data-package-id="${pkg.id}" aria-pressed="false" aria-label="Save package to wishlist">&#9825;</button>
                </div>
                <div class="card-body">
                    <span class="badge">${pkg.region} &bull; ${pkg.difficulty} &bull; ${pkg.duration} Days</span>
                    <h3>${pkg.title}</h3>
                    <p>${pkg.summary}</p>
                    <p><strong>Itinerary:</strong> ${pkg.itinerary}</p>
                    <p><strong>Carbon Offset:</strong> ${pkg.carbonKg} kg CO2e</p>
                    <div class="price-tag">${formatPKR(pkg.pricePkr)} <small>/ person</small></div>
                    <div class="card-actions">
                        <a href="enquiry.html?package_id=${pkg.id}" class="btn btn-primary">Reserve in PKR</a>
                    </div>
                </div>
            </article>
        `).join('');
        syncHeartButtonsUI();
    }

    if (catalogGrid) {
        renderPackages(PACKAGES_DATA);
        if (filterForm) {
            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const region = document.getElementById('region')?.value || '';
                const difficulty = document.getElementById('difficulty')?.value || '';
                const maxPkr = parseInt(document.getElementById('max_pkr')?.value || '0', 10);
                const filtered = PACKAGES_DATA.filter(p => {
                    if (region && p.region !== region) return false;
                    if (difficulty && p.difficulty !== difficulty) return false;
                    if (maxPkr > 0 && p.pricePkr > maxPkr) return false;
                    return true;
                });
                renderPackages(filtered);
            });
        }
    }

    // Dynamic PKR Trip Cost Calculator on enquiry.html
    const pkgSelect = document.getElementById('package_id');
    const guestsInput = document.getElementById('guests');
    const totalDisplay = document.getElementById('estimated_total_display');
    const totalHidden = document.getElementById('estimated_total_pkr');

    const params = new URLSearchParams(window.location.search);
    if (pkgSelect && params.get('package_id')) {
        pkgSelect.value = params.get('package_id');
    }

    function updatePkrEstimate() {
        if (!pkgSelect || !guestsInput || !totalDisplay) return;
        const selectedOption = pkgSelect.options[pkgSelect.selectedIndex];
        const basePrice = parseInt(selectedOption?.dataset?.price || '68000', 10);
        const guests = Math.max(1, parseInt(guestsInput.value || '1', 10));
        const total = basePrice * guests;
        totalDisplay.textContent = formatPKR(total);
        if (totalHidden) totalHidden.value = total;
    }

    if (pkgSelect && guestsInput) {
        pkgSelect.addEventListener('change', updatePkrEstimate);
        guestsInput.addEventListener('input', updatePkrEstimate);
        updatePkrEstimate();
    }

    // Status Banner from URL query parameters
    const statusBox = document.getElementById('status-banner');
    if (statusBox && (params.get('status') || params.get('msg'))) {
        const isOk = params.get('status') === 'success' || params.get('auth') === '1';
        const text = params.get('msg') || (isOk ? 'Action completed successfully.' : 'Please sign up or sign in to continue.');
        statusBox.innerHTML = `<div class="alert ${isOk ? 'alert-success' : 'alert-error'}">${text}</div>`;
    }

    // Gallery Category Filter on gallery.html
    const filterBtns = document.querySelectorAll('[data-filter]');
    const galleryCards = document.querySelectorAll('[data-category]');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.filter;
            filterBtns.forEach(b => b.classList.remove('btn-primary'));
            btn.classList.add('btn-primary');
            galleryCards.forEach(card => {
                card.style.display = (cat === 'All' || card.dataset.category === cat) ? 'flex' : 'none';
            });
        });
    });

    initAuthAndWishlist();
});
