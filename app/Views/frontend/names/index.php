<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<style>
    .name-card {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid #eee;
        background: #fff;
    }
    .name-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(75, 0, 130, 0.1);
        border-color: #FEE253;
    }
    .hero-section {
        background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), 
                    url('https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&q=80&w=2000');
        background-position: center;
    }
    .gender-pill {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .gender-Boys { background: #e0f2fe; color: #0369a1; }
    .gender-Girls { background: #fdf2f8; color: #be185d; }
    .gender-Unisex { background: #f3f4f6; color: #374151; }

    /* Alphabet Filter Styles */
    .letter-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid #eee;
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        color: #666;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .letter-btn:hover {
        border-color: #FEE253;
        background: #fffbef;
    }
    .letter-btn.active {
        background: #FEE253;
        border-color: #FEE253;
        color: #000;
    }
    .alphabet-container {
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none;  /* IE/Edge */
    }
    .alphabet-container::-webkit-scrollbar {
        display: none; /* Chrome/Safari */
    }
</style>

<!-- HERO SECTION -->
<section class="hero-section py-12 md:py-24 px-6 text-center border-b border-gray-100">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl md:text-5xl font-[500] text-gray-900 mb-6 drop-shadow-sm" style="font-family: 'Playfair Display', serif;">
            Find the Perfect Name for Your Little One
        </h1>
        <p class="text-md md:text-lg text-gray-600 mb-10 max-w-2xl mx-auto">
            Explore our curated collection of beautiful baby names, their origins, and their special meanings.
        </p>

        <!-- SEARCH BAR -->
        <div class="max-w-2xl mx-auto flex gap-4 bg-white p-2 rounded-sm shadow-lg border border-black/5">
            <input type="text" id="nameSearch" placeholder="Search names..." 
                   class="flex-1 px-6 py-1.5 md:py-2 text:md md:text-lg focus:outline-none bg-transparent">
            <button class="all-btn click-sound custom-shadow bg-[#FEE253] border border-black text-[15px] px-4 md:px-6  py-1.5 md:py-2 font-[500] hover:bg-yellow-500">
                <i class="ti ti-search"></i> Search
            </button>
        </div>
    </div>
</section>

<!-- FILTERS SECTION -->
<section class="bg-gray-50 py-8 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-3 md:px-6">
        <!-- Gender Filters -->
        <div class="flex flex-wrap justify-center gap-3 md:gap-6 mb-8">
            <button class="filter-btn active bg-indigo-900 text-white px-5 py-1.5 md:px-6 md:py-2 rounded-full font-[500] transition-all hover:scale-105" data-gender="all">All</button>
            <button class="filter-btn bg-white border border-gray-200 text-gray-700 px-5 py-1.5 md:px-6 md:py-2 rounded-full font-[500] transition-all hover:bg-pink-50 hover:border-pink-200 hover:text-pink-700 hover:scale-105" data-gender="Girls">Girls</button>
            <button class="filter-btn bg-white border border-gray-200 text-gray-700 px-5 py-1.5 md:px-6 md:py-2 rounded-full font-[500] transition-all hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 hover:scale-105" data-gender="Boys">Boys</button>
            <button class="filter-btn bg-white border border-gray-200 text-gray-700 px-5 py-1.5 md:px-6 md:py-2 rounded-full font-[500] transition-all hover:bg-gray-100 hover:scale-105 hover:text-blue-700" data-gender="Unisex">Unisex</button>
        </div>

        <!-- Alphabet Filters -->
        <div class="alphabet-container overflow-x-auto">
            <div class="flex justify-start md:justify-center gap-2 min-w-max pb-2">
                <button class="letter-btn active" data-letter="all">ALL</button>
                <?php foreach (range('A', 'Z') as $char): ?>
                    <button class="letter-btn" data-letter="<?= $char ?>"><?= $char ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- NAMES GRID -->
<section class="py-12 md:py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div id="namesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php if(!empty($names)): ?>
                <?php foreach($names as $name): ?>
                    <div class="name-card p-8 rounded-sm relative group cursor-default" data-gender="<?= esc($name->gender) ?>" data-name="<?= strtolower(esc($name->name)) ?>">
                        <div class="flex justify-between items-start mb-4">
                            <span class="gender-pill gender-<?= esc($name->gender) ?>">
                                <?= esc($name->gender) ?>
                            </span>
                            <span class="text-gray-300 group-hover:text-[#FEE253] transition-colors">
                                <i class="ti ti-heart fs-5"></i>
                            </span>
                        </div>
                        <h3 class="text-2xl font-[600] text-gray-900 mb-2 truncate" style="font-family: 'Playfair Display', serif;">
                            <?= esc($name->name) ?>
                        </h3>
                        <p class="text-sm text-indigo-600 font-[500] mb-2 md:mb-4 uppercase tracking-wider">
                            Origin: <?= esc($name->origin ?: 'Universal') ?>
                        </p>
                        <div class="pt-4 border-t border-gray-50">
                            <p class="text-sm text-gray-500 italic leading-relaxed">
                                "<?= esc($name->meaning ?: 'A beautiful name for your child') ?>"
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- No Results State -->
                <div id="noResults" class="col-span-full text-center py-20 opacity-40 hidden">
                    <img src="https://cdn-icons-png.flaticon.com/512/12102/12102911.png" class="mx-auto mb-4 w-12 h-12 grayscale">
                    <p class="text-xl">No names matching your search...</p>
                </div>
            <?php else: ?>
                <div class="col-span-full text-center py-20 grayscale opacity-50">
                    <img src="https://cdn-icons-png.flaticon.com/512/2748/2748558.png" width="80" class="mx-auto mb-4 opacity-20">
                    <p class="text-xl text-gray-400">No names found yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('nameSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const letterBtns = document.querySelectorAll('.letter-btn');
    const nameCards = document.querySelectorAll('.name-card');
    const noResults = document.getElementById('noResults');

    let currentGender = 'all';
    let currentLetter = 'all';
    let currentSearch = '';

    function filterNames() {
        let visibleCount = 0;
        nameCards.forEach(card => {
            const gender = card.getAttribute('data-gender');
            const name = card.getAttribute('data-name');
            
            const matchesGender = (currentGender === 'all' || gender === currentGender);
            const matchesLetter = (currentLetter === 'all' || name.startsWith(currentLetter.toLowerCase()));
            const matchesSearch = name.includes(currentSearch);

            if (matchesGender && matchesLetter && matchesSearch) {
                card.style.display = 'block';
                setTimeout(() => card.style.opacity = '1', 10);
                visibleCount++;
            } else {
                card.style.opacity = '0';
                setTimeout(() => card.style.display = 'none', 300);
            }
        });

        if (visibleCount === 0 && nameCards.length > 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', (e) => {
        currentSearch = e.target.value.toLowerCase();
        filterNames();
    });

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active', 'bg-indigo-900', 'text-white'));
            filterBtns.forEach(b => b.classList.add('bg-white', 'text-gray-700'));
            
            btn.classList.add('active', 'bg-indigo-900', 'text-white');
            btn.classList.remove('bg-white', 'text-gray-700');
            
            currentGender = btn.getAttribute('data-gender');
            filterNames();
        });
    });

    letterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            letterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            currentLetter = btn.getAttribute('data-letter');
            filterNames();
        });
    });
});
</script>

<?= $this->include('frontend/include/footer'); ?>
