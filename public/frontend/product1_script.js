function switchTab(target) {
    const allTabs = document.querySelectorAll('.tab-btn');
    const descPane = document.getElementById('tab-pane-desc');
    const infoPane = document.getElementById('tab-pane-info');
    const feedbackPane = document.getElementById('tab-pane-feedback');
    const videoBlock = document.getElementById('video-block');

    allTabs.forEach(tab => { tab.classList.remove('active'); tab.classList.add('text-muted'); });
    descPane.classList.replace('d-block', 'd-none');
    infoPane.classList.replace('d-block', 'd-none');
    feedbackPane.classList.replace('d-block', 'd-none');

    if (target === 'desc') {
        allTabs[0].classList.add('active'); allTabs[0].classList.remove('text-muted');
        descPane.classList.replace('d-none', 'd-block'); videoBlock.classList.replace('d-none', 'd-block');
    } else if (target === 'info') {
        allTabs[1].classList.add('active'); allTabs[1].classList.remove('text-muted');
        infoPane.classList.replace('d-none', 'd-block'); videoBlock.classList.replace('d-none', 'd-block');
    } else if (target === 'feedback') {
        allTabs[2].classList.add('active'); allTabs[2].classList.remove('text-muted');
        feedbackPane.classList.replace('d-none', 'd-block'); videoBlock.classList.replace('d-block', 'd-none');
    }
}

// --- 2. PRODUCT GALLERY & ZOOM LOGIC ---

$(document).ready(function() {
    if ($.fn.zoom) {
        $('#zoom-container').zoom({ 
            url: $('#main-product-img').attr('src'),
            magnify: 2.4 
        });
    }
});

function changeMainImage(element, newSrc) {
    document.getElementById('main-product-img').src = newSrc;
    
    const thumbnails = document.querySelectorAll('.thumb-img');
    thumbnails.forEach(thumb => {
        thumb.classList.remove('border-success', 'active-thumb');
        thumb.classList.add('border-light-subtle');
    });
    element.classList.remove('border-light-subtle');
    element.classList.add('border-success', 'active-thumb');

    if (window.jQuery && $.fn.zoom) {
        $('#zoom-container').trigger('zoom.destroy'); 
        $('#zoom-container').zoom({ 
            url: newSrc,
            magnify: 2.4
        });
    }
}

function scrollThumbs(direction) {
    const container = document.getElementById('thumb-container');
    const thumbs = Array.from(container.querySelectorAll('.thumb-img'));
    
    let activeIndex = thumbs.findIndex(img => img.classList.contains('active-thumb'));
    
    let newIndex = activeIndex + direction;
    if (newIndex < 0) newIndex = thumbs.length - 1; 
    if (newIndex >= thumbs.length) newIndex = 0;    
    
    thumbs[newIndex].click();
    
    container.scrollBy({ top: direction * 85, behavior: 'smooth' });
}


// --- 3. PRODUCT QUANTITY LOGIC ---
let currentQty = 5;

function changeProductQty(change) {
    currentQty += change;
    if(currentQty < 1) currentQty = 1; 
    document.getElementById('product-qty').innerText = currentQty;
}

function addCurrentProductToCart() {
    if (typeof addToCart === 'function') {
        addToCart('prod_cabbage', 'Chinese Cabbage', 17.28, '/frontend/assets/cabbage-main.png', currentQty);
    } else {
        console.error("ecommerce_app.js is missing!");
    }
}

// --- 4. SHOPPING CART LOGIC ---
function openCart() {
    if (typeof renderPopupCart === 'function') {
        renderPopupCart();
    }
    document.getElementById('cart-sidebar').classList.add('open');
    document.getElementById('cart-overlay').classList.add('show');
    document.body.style.overflow = 'hidden'; 
}

function closeCart() {
    document.getElementById('cart-sidebar').classList.remove('open');
    document.getElementById('cart-overlay').classList.remove('show');
    document.body.style.overflow = 'auto'; 
}

// --- 5. HEADER LAYOUT TOGGLE (DESKTOP SEARCH) ---
function toggleHeaderLayout() {
    const defaultLayout = document.getElementById('header-layout-default');
    const searchLayout = document.getElementById('header-layout-search');
    
    if (defaultLayout && searchLayout) {
        if (defaultLayout.classList.contains('d-block')) {
            defaultLayout.classList.replace('d-block', 'd-none');
            searchLayout.classList.replace('d-none', 'd-block');
        } else {
            searchLayout.classList.replace('d-block', 'd-none');
            defaultLayout.classList.replace('d-none', 'd-block');
        }
    }
}

// --- 6. MOBILE SEARCH TOGGLE (OFFCANVAS) ---
function toggleMobileSearch() {
    const trigger = document.getElementById('mobileSearchTrigger');
    const searchBar = document.getElementById('mobileSearchBar');
    const navLinks = document.getElementById('mobileNavLinks');
    const bottomIcons = document.getElementById('mobileBottomIcons');
    
    if (searchBar && trigger && navLinks) {
        if (searchBar.classList.contains('d-none')) {
            searchBar.classList.remove('d-none');
            trigger.classList.add('d-none');
            navLinks.classList.add('d-none');
            if (bottomIcons) {
                bottomIcons.classList.remove('border-top', 'pt-4', 'mb-4');
                bottomIcons.classList.add('my-auto');
            }
        } else {
            searchBar.classList.add('d-none');
            trigger.classList.remove('d-none');
            navLinks.classList.remove('d-none');
            if (bottomIcons) {
                bottomIcons.classList.remove('my-auto');
                bottomIcons.classList.add('border-top', 'pt-4', 'mb-4');
            }
        }
    }
}
