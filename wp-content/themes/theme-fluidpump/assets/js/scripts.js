// Datos inyectados por functions.php (rutas estáticas como fallback del prototipo).
window.fluidpumpData = window.fluidpumpData || {
    isWordPress: false,
    themeUrl: '',
    homeUrl: 'index.html',
    shopUrl: 'tienda.html',
    cartUrl: 'checkout.html',
    checkoutUrl: 'checkout.html',
    categoriesUrl: 'categorias.html',
    solutionsUrl: 'soluciones.html'
};

// Modal de búsqueda del catálogo.
(function () {
    var toggle = document.querySelector('.header-search-toggle');
    var modal = document.getElementById('header-search-modal');
    var closeButton = document.querySelector('.header-search-close');
    var searchInput = document.getElementById('headerProductSearch');
    var closeTimer;
    if (!toggle || !modal || !closeButton) return;

    function openSearch() {
        window.clearTimeout(closeTimer);
        modal.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(function () {
            modal.classList.add('is-open');
            if (searchInput) searchInput.focus();
        });
    }

    function closeSearch() {
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        modal.classList.remove('is-open');
        closeTimer = window.setTimeout(function () {
            if (toggle.getAttribute('aria-expanded') === 'false') modal.hidden = true;
        }, 180);
        toggle.focus();
    }

    toggle.addEventListener('click', function () {
        if (toggle.getAttribute('aria-expanded') === 'true') {
            closeSearch();
        } else {
            openSearch();
        }
    });

    closeButton.addEventListener('click', closeSearch);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeSearch();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            closeSearch();
        }
    });
})();

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar-main');
    if (!navbar) return;
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Smooth scroll for same-page links, including WordPress home URLs such as /#servicios.
document.querySelectorAll('.navbar-main a[href*="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
        var destination = new URL(this.href, window.location.href);
        var currentPath = window.location.pathname.replace(/\/$/, '') || '/';
        var destinationPath = destination.pathname.replace(/\/$/, '') || '/';
        if (destination.origin !== window.location.origin || destinationPath !== currentPath || !destination.hash) return;

        var target = document.getElementById(decodeURIComponent(destination.hash.slice(1)));
        if (!target) return;

        e.preventDefault();
        window.history.pushState(null, '', destination.pathname + destination.search + destination.hash);
        var navbar = document.querySelector('.navbar-main');
        var offset = (navbar ? navbar.offsetHeight : 0) + 10;
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });

        var navCollapse = document.querySelector('.navbar-collapse');
        if (navCollapse && navCollapse.classList.contains('show') && window.bootstrap) {
            var collapse = bootstrap.Collapse.getInstance(navCollapse);
            if (!collapse) collapse = new bootstrap.Collapse(navCollapse, { toggle: false });
            collapse.hide();
        }
    });
});

// Scroll reveal animation
function revealOnScroll() {
    var reveals = document.querySelectorAll('.reveal');
    reveals.forEach(function(el) {
        var windowHeight = window.innerHeight;
        var elementTop = el.getBoundingClientRect().top;
        var revealPoint = 120;
        if (elementTop < windowHeight - revealPoint) {
            el.classList.add('visible');
        }
    });
}
window.addEventListener('scroll', revealOnScroll);
window.addEventListener('load', revealOnScroll);

// Counter animation
function animateCounters() {
    var counters = document.querySelectorAll('.counter');
    counters.forEach(function(counter) {
        var target = parseInt(counter.getAttribute('data-target'));
        var current = 0;
        var increment = target / 60;
        var timer = setInterval(function() {
            current += increment;
            if (current >= target) {
                counter.textContent = '+' + target;
                clearInterval(timer);
            } else {
                counter.textContent = '+' + Math.floor(current);
            }
        }, 30);
    });
}

// Trigger counters when trust section is in view
var trustObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
        if (entry.isIntersecting) {
            animateCounters();
            trustObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

var trustSection = document.querySelector('.trust-band');
if (trustSection) trustObserver.observe(trustSection);

// Mobile catalogue filters (also used by the legacy tienda.html prototype).
function openFiltros() {
    var sidebar = document.getElementById('filtrosSidebar');
    if (sidebar) sidebar.classList.add('show');
    var overlay = document.getElementById('filtrosOverlay');
    if (overlay) overlay.classList.add('show');
    document.body.classList.add('filtros-open');
}

function closeFiltros() {
    var sidebar = document.getElementById('filtrosSidebar');
    if (sidebar) sidebar.classList.remove('show');
    var overlay = document.getElementById('filtrosOverlay');
    if (overlay) overlay.classList.remove('show');
    document.body.classList.remove('filtros-open');
}

function clearFilters() {
    var sidebar = document.getElementById('filtrosSidebar');
    if (!sidebar) return;
    document.querySelectorAll('.category-tile.active').forEach(function (tile) { tile.classList.remove('active'); });
    sidebar.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(function (input) {
        input.checked = false;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
    sidebar.querySelectorAll('input[type="search"], input[type="text"]').forEach(function (input) {
        input.value = '';
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });
    sidebar.querySelectorAll('select').forEach(function (select) {
        select.selectedIndex = 0;
        select.dispatchEvent(new Event('change', { bubbles: true }));
    });
}

// Active nav link on scroll
var sections = document.querySelectorAll('section[id]');
function updateActiveNavLink() {
    var scrollY = window.pageYOffset;
    var navLinks = Array.from(document.querySelectorAll('.navbar-main .nav-link[href*="#"], .navbar-main .nav-link[href]'));
    navLinks.forEach(function(link) { link.classList.remove('active'); });
    sections.forEach(function(section) {
        var sectionHeight = section.offsetHeight;
        var sectionTop = section.offsetTop - 100;
        var sectionId = section.getAttribute('id');
        var navLink = navLinks.find(function(link) {
            var destination = new URL(link.href, window.location.href);
            var destinationPath = destination.pathname.replace(/\/$/, '') || '/';
            var currentPath = window.location.pathname.replace(/\/$/, '') || '/';
            var matchesSection = destination.hash === '#' + sectionId || (!destination.hash && sectionId === 'inicio');
            return destination.origin === window.location.origin && destinationPath === currentPath && matchesSection;
        });
        if (navLink) {
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                navLink.classList.add('active');
            } else {
                navLink.classList.remove('active');
            }
        }
    });
}
window.addEventListener('scroll', updateActiveNavLink);
window.addEventListener('load', updateActiveNavLink);

// Catálogo: búsqueda global, filtros de categoría y acceso desde tarjetas visuales.
document.addEventListener('DOMContentLoaded', function () {
    var grid = document.getElementById('productGrid');
    if (!grid) return;
    var categoryMap = {
        'pozo profundo': 'cat-pozo', 'superficie': 'cat-superficie', 'achique': 'cat-achique',
        'tableros y control': 'cat-tableros', 'estanques y presurización': 'cat-estanques',
        'accesorios e insumos': 'cat-accesorios'
    };
    var slugMap = {
        'pozo-profundo': 'cat-pozo', 'bombas-de-superficie': 'cat-superficie',
        'tableros-y-control': 'cat-tableros', 'estanques-y-presurizacion': 'cat-estanques',
        'accesorios-e-insumos': 'cat-accesorios'
    };
    var cards = Array.from(grid.querySelectorAll('.tienda-product-card'));
    var search = document.getElementById('catalogSearch');
    var tiles = document.querySelectorAll('[data-filter-category]');
    cards.forEach(function (card) {
        var col = card.closest('.col-sm-6, .col-md-6, .col-xl-4') || card.parentElement;
        var category = (col && col.dataset.category) || (card.querySelector('.card-category')?.textContent || '').trim().toLowerCase();
        if (col) col.dataset.category = category;
    });
    function applyFilters() {
        var active = Array.from(document.querySelectorAll('.filtros-sidebar input[type="checkbox"][id^="cat-"]:checked'))
            .map(function (input) { return input.id; }).filter(function (id) { return id !== 'cat-bombas'; });
        var term = (search?.value || '').trim().toLowerCase();
        cards.forEach(function (card) {
            var col = card.closest('[data-category]') || card.parentElement;
            var category = col.dataset.category || '';
            var slugMatch = slugMap[category] || ('cat-' + category);
            var categoryMatch = !active.length || active.some(function (id) { return id === slugMatch || categoryMap[category] === id; });
            var textMatch = !term || card.textContent.toLowerCase().includes(term);
            col.hidden = !(categoryMatch && textMatch);
        });
        var count = cards.filter(function (card) { return !(card.closest('[data-category]') || card.parentElement).hidden; }).length;
        var result = document.querySelector('.result-count');
        if (result) result.innerHTML = 'Mostrando <strong>' + count + '</strong> productos de esta página';
    }
    document.querySelectorAll('.filtros-sidebar input[type="checkbox"][id^="cat-"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (input.id === 'cat-bombas' && input.checked) {
                document.querySelectorAll('.filtros-sidebar input[id^="cat-"]:not(#cat-bombas)').forEach(function (item) { item.checked = false; });
            } else if (input.id !== 'cat-bombas' && input.checked) {
                var all = document.getElementById('cat-bombas'); if (all) all.checked = false;
            }
            applyFilters();
        });
    });
    search?.addEventListener('input', applyFilters);
    tiles.forEach(function (tile) {
        tile.addEventListener('click', function () {
            var id = ({ pozo: 'cat-pozo', superficie: 'cat-superficie', achique: 'cat-achique', tableros: 'cat-tableros', estanques: 'cat-estanques', accesorios: 'cat-accesorios' })[tile.dataset.filterCategory];
            document.querySelectorAll('.filtros-sidebar input[id^="cat-"]').forEach(function (input) { input.checked = input.id === id; });
            tiles.forEach(function (item) { item.classList.toggle('active', item === tile); });
            applyFilters();
            document.querySelector('.tienda-page')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (window.innerWidth < 992) closeFiltros();
        });
    });
    // Búsqueda procedente de la barra global (?q=...)
    var query = new URLSearchParams(window.location.search);
    var queryTerm = query.get('q') || query.get('s') || '';
    if (search && queryTerm) { search.value = queryTerm; }
    var initialCategory = query.get('categoria');
    var categoryCheckboxId = ({
        pozo: 'cat-pozo', superficie: 'cat-superficie', achique: 'cat-achique',
        tableros: 'cat-tableros', estanques: 'cat-estanques', accesorios: 'cat-accesorios'
    })[initialCategory];
    if (categoryCheckboxId) {
        var categoryCheckbox = document.getElementById(categoryCheckboxId);
        if (categoryCheckbox) {
            categoryCheckbox.checked = true;
            categoryCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
        } else applyFilters();
    } else applyFilters();


});

// Sincroniza el contador del carrito en todas las páginas y conserva el carrito local.
if (!window.fluidpumpData.isWordPress) document.addEventListener('DOMContentLoaded', function () {
    var cartKey = 'fluidpump-cart';
    function readCart() {
        try { return JSON.parse(localStorage.getItem(cartKey) || '[]'); } catch (error) { return []; }
    }
    function updateBadges() {
        var count = readCart().reduce(function (total, item) { return total + Math.max(1, Number(item.quantity) || 1); }, 0);
        document.querySelectorAll('.cart-count').forEach(function (badge) {
            badge.textContent = count;
            badge.closest('.nav-cart')?.setAttribute('aria-label', 'Carrito de compras, ' + count + (count === 1 ? ' producto' : ' productos'));
        });
    }
    function storeItem(item, quantity) {
        var cart = readCart();
        var found = cart.find(function (entry) { return entry.sku && entry.sku === item.sku; });
        if (found) found.quantity = (Number(found.quantity) || 1) + quantity;
        else { item.quantity = quantity; cart.push(item); }
        try { localStorage.setItem(cartKey, JSON.stringify(cart)); } catch (error) { /* El usuario podrá seguir al checkout aunque el almacenamiento esté deshabilitado. */ }
        updateBadges();
    }
    updateBadges();

    document.querySelectorAll('.btn-add-card').forEach(function (button) {
        button.addEventListener('click', function () {
            var card = button.closest('.tienda-product-card');
            if (!card) return;
            storeItem({
                name: card.querySelector('h6')?.textContent.trim() || 'Producto FluidPump',
                sku: card.querySelector('.card-sku')?.textContent.replace('SKU:', '').trim() || '',
                price: card.querySelector('.card-price')?.textContent.trim() || ''
            }, 1);
            window.location.href = window.fluidpumpData.checkoutUrl;
        });
    });

    var detailAdd = document.querySelector('.producto-info-card .btn-add-cart');
    if (detailAdd) {
        detailAdd.addEventListener('click', function (event) {
            event.preventDefault();
            var quantity = Math.max(1, parseInt(document.getElementById('qtyInput')?.value, 10) || 1);
            var skuText = document.querySelector('.producto-info-card')?.innerText.match(/SKU\s*:?\s*([A-Z0-9-]+)/i);
            storeItem({
                name: document.querySelector('.producto-info-card h1, .producto-info-card h2')?.textContent.trim() || document.title,
                sku: skuText ? skuText[1] : 'FP-PED-150M',
                price: document.querySelector('.producto-info-card .producto-price')?.textContent.trim() || ''
            }, quantity);
            window.location.href = window.fluidpumpData.checkoutUrl;
        });
    }
});

// Contenido por industria para la página editorial de soluciones.
document.addEventListener('DOMContentLoaded', function () {
    var page = document.getElementById('industrySolution');
    if (!page) return;
    var industries = {
        edificios: {
            title: 'Edificios y Condominios', intro: 'Venta y dimensionamiento de equipos para sistemas de impulsión, con instalación y contratos de mantención preventiva de salas de bombas.',
            challengeTitle: 'Continuidad, presión y eficiencia en cada edificio', challenge: 'Las variaciones de demanda, las fallas inesperadas y la falta de mantención pueden interrumpir el suministro y afectar a toda una comunidad.',
            points: ['Presión estable en todos los pisos y horarios.', 'Menos detenciones imprevistas y costos de emergencia.', 'Equipos dimensionados para la demanda real del edificio.'],
            responseTitle: 'Equipos, ingeniería e instalación', response: 'Dimensionamos sistemas de impulsión, preparamos planimetría y suministramos equipos; la instalación y mantención en terreno respaldan cada solución.',
            services: [['fa-gauge-high','Dimensionamiento y planimetría'],['fa-screwdriver-wrench','Venta e instalación de equipos'],['fa-calendar-check','Contratos de mantención preventiva']],
            category: 'estanques', productsIntro: 'Presurización, reserva y control para salas de bombas y redes comunitarias.',
            products: [['fa-water','Estanques y presurización','Sistemas hidroneumáticos, estanques y accesorios de presión.','estanques'],['fa-sliders','Tableros y control','Protección y automatización para equipos de presión.','tableros'],['fa-gears','Bombas de superficie','Alternativas para redes de abastecimiento y refuerzo.','superficie']], image: window.fluidpumpData.themeUrl + '/assets/img/pexels-1.jpg'
        },
        agricultura: {
            title: 'Sector Agrícola', intro: 'Bombeo confiable para pozos, riego y abastecimiento agrícola, con alternativas eficientes según la fuente de agua.',
            challengeTitle: 'Disponibilidad de agua en condiciones exigentes', challenge: 'La profundidad del pozo, la distancia de impulsión y las variaciones estacionales exigen seleccionar correctamente cada componente.',
            points: ['Captación adecuada a profundidad y caudal requerido.', 'Soluciones para riego y abastecimiento de predios agrícolas.', 'Opciones de bombeo eficiente y preparación para sistemas solares.'],
            responseTitle: 'Ingeniería y equipos para el sector agrícola', response: 'Dimensionamos proyectos de impulsión según fuente, caudal y altura; suministramos e instalamos equipos y desarrollamos alternativas con energías renovables.',
            services: [['fa-ruler-combined','Dimensionamiento y planimetría'],['fa-water','Venta e instalación para pozos'],['fa-solar-panel','Proyectos de energías renovables']],
            category: 'pozo', productsIntro: 'Equipos para captación de agua, impulsión y riego en predios agrícolas.',
            products: [['fa-arrow-down','Bombas de pozo profundo','Equipos sumergibles para pozos y captaciones.','pozo'],['fa-faucet-drip','Bombas de superficie','Impulsión para riego, estanques y abastecimiento.','superficie'],['fa-microchip','Tableros y control','Protección y control para motores de bombeo.','tableros']], image: window.fluidpumpData.themeUrl + '/assets/img/pexels-2.jpg'
        },
        industrias: {
            title: 'Industrias y Plantas', intro: 'Licitaciones, dimensionamiento, suministro de equipos y control para sistemas hidráulicos industriales.',
            challengeTitle: 'Confiabilidad para procesos que no pueden detenerse', challenge: 'Una falla de bombeo puede afectar producción, seguridad y continuidad. La selección de equipos y su control deben responder a cada proceso.',
            points: ['Selección técnica para condiciones de operación específicas.', 'Protecciones eléctricas y control de equipos.', 'Planificación de mantención y respuesta técnica especializada.'],
            responseTitle: 'Ingeniería, suministro y respaldo en terreno', response: 'Desarrollamos proyectos de impulsión con dimensionamiento, planimetría y suministro de equipos; completamos la solución con instalación y contratos de mantención.',
            services: [['fa-industry','Dimensionamiento de sistemas de impulsión'],['fa-bolt','Planimetría, tableros y control'],['fa-headset','Instalación y mantención preventiva']],
            category: 'tableros', productsIntro: 'Equipos de bombeo, tableros y control para proyectos y aplicaciones industriales.',
            products: [['fa-microchip','Tableros y control','Protección, automatización y operación de equipos.','tableros'],['fa-gears','Bombas de superficie','Equipos para procesos y sistemas de circulación.','superficie'],['fa-droplet','Bombas de achique','Drenaje y manejo de aguas para instalaciones y faenas.','achique']], image: window.fluidpumpData.themeUrl + '/assets/img/pexels-3.jpg'
        }
    };
    var params = new URLSearchParams(window.location.search);
    var key = params.get('industria');
    if (!industries[key]) key = 'edificios';
    var item = industries[key];
    page.dataset.industry = key;
    document.title = item.title + ' | Soluciones FluidPump';
    document.getElementById('solutionHero').style.setProperty('--solution-image', "url('" + item.image + "')");
    ['solutionTitle', 'solutionBreadcrumb'].forEach(function (id) { document.getElementById(id).textContent = item.title; });
    document.getElementById('solutionIntro').textContent = item.intro;
    document.getElementById('challengeTitle').textContent = item.challengeTitle;
    document.getElementById('challengeCopy').textContent = item.challenge;
    document.getElementById('responseTitle').textContent = item.responseTitle;
    document.getElementById('responseCopy').textContent = item.response;
    document.getElementById('productsIntro').textContent = item.productsIntro;
    var primaryUrl = window.fluidpumpData.shopUrl + '?categoria=' + encodeURIComponent(item.category);
    document.getElementById('solutionPrimaryCta').href = primaryUrl;
    document.getElementById('solutionCatalogCta').href = primaryUrl;
    document.getElementById('challengeList').innerHTML = item.points.map(function (text) { return '<li><i class="fas fa-check"></i><span>' + text + '</span></li>'; }).join('');
    document.getElementById('serviceList').innerHTML = item.services.map(function (service) { return '<div><i class="fas ' + service[0] + '"></i><span>' + service[1] + '</span></div>'; }).join('');
    document.getElementById('solutionProducts').innerHTML = item.products.map(function (product) {
        return '<a class="solution-product-card" href="' + window.fluidpumpData.shopUrl + '?categoria=' + encodeURIComponent(product[3]) + '"><span class="solution-product-icon"><i class="fas ' + product[0] + '"></i></span><strong>' + product[1] + '</strong><span>' + product[2] + '</span><em>Ver categoría <i class="fas fa-arrow-right"></i></em></a>';
    }).join('');
    document.querySelectorAll('[data-industry-tab]').forEach(function (tab) {
        if (tab.dataset.industryTab === key) { tab.classList.add('active'); tab.setAttribute('aria-current', 'page'); }
    });
});

// Barra de progreso de desplazamiento con actualización agrupada por frame.
document.addEventListener('DOMContentLoaded', function () {
    var bar = document.getElementById('scrollFlow');
    var fill = document.getElementById('scrollFlowFill');
    if (!bar || !fill) return;
    var queued = false;
    function updateFlow() {
        queued = false;
        var scrollable = document.documentElement.scrollHeight - window.innerHeight;
        var percentage = scrollable > 0 ? Math.min(100, Math.max(0, (window.scrollY / scrollable) * 100)) : 0;
        fill.style.width = percentage.toFixed(2) + '%';
        bar.setAttribute('aria-valuenow', String(Math.round(percentage)));
    }
    function queueUpdate() {
        if (queued) return;
        queued = true;
        window.requestAnimationFrame(updateFlow);
    }
    window.addEventListener('scroll', queueUpdate, { passive: true });
    window.addEventListener('resize', queueUpdate, { passive: true });
    updateFlow();
});

// Asistente de aplicación: traduce la necesidad a una categoría existente.
document.addEventListener('DOMContentLoaded', function () {
    var select = document.getElementById('applicationType');
    var link = document.getElementById('applicationGo');
    var suggestion = document.getElementById('applicationSuggestion');
    if (!select || !link) return;
    var applications = {
        estanques: { text: 'Recomendación: sistemas de presurización y almacenamiento.', category: 'estanques' },
        pozo: { text: 'Recomendación: bombas para pozo profundo y sistemas de impulsión para riego.', category: 'pozo' },
        achique: { text: 'Recomendación: bombas de achique para drenaje y aplicaciones industriales.', category: 'achique' }
    };
    function applySuggestion() {
        var option = applications[select.value];
        if (!option) {
            link.href = window.fluidpumpData.shopUrl;
            link.setAttribute('aria-disabled', 'true');
            if (suggestion) suggestion.textContent = 'Elige una aplicación y te llevamos a la categoría recomendada.';
            return;
        }
        link.href = window.fluidpumpData.shopUrl + '?categoria=' + encodeURIComponent(option.category);
        link.setAttribute('aria-disabled', 'false');
        if (suggestion) suggestion.textContent = option.text;
    }
    var currentIndustry = document.getElementById('industrySolution')?.dataset.industry;
    var defaults = { edificios: 'estanques', agricultura: 'pozo', industrias: 'achique' };
    if (defaults[currentIndustry]) select.value = defaults[currentIndustry];
    select.addEventListener('change', applySuggestion);
    applySuggestion();
});
