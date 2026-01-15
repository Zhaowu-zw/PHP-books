// 响应式导航菜单
function toggleMenu() {
    const navLinks = document.querySelector('.nav-links');
    navLinks.classList.toggle('active');
}

// 轮播图功能
function initCarousel() {
    const carouselItems = document.querySelectorAll('.carousel-item');
    let currentIndex = 0;
    const totalItems = carouselItems.length;
    
    if (totalItems === 0) return;
    
    // 设置初始显示项
    carouselItems[currentIndex].classList.add('active');
    
    // 自动轮播
    setInterval(() => {
        carouselItems[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % totalItems;
        carouselItems[currentIndex].classList.add('active');
    }, 3000);
}

// 收藏功能
function toggleCollection(bookId, userId, btnElement) {
    if (!userId) {
        alert('请先登录');
        return;
    }
    
    // 使用传入的按钮元素，而不是通过id查找
    const btn = btnElement;
    const heartIcon = btn.querySelector('i.fas.fa-heart');
    const isCollected = btn.classList.contains('active');
    
    fetch('includes/collection.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `book_id=${bookId}&action=${isCollected ? 'remove' : 'add'}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (isCollected) {
                btn.classList.remove('active');
                heartIcon.style.color = '#ccc'; // 未收藏时灰色
            } else {
                btn.classList.add('active');
                heartIcon.style.color = '#e74c3c'; // 收藏后红色
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('操作失败，请重试');
    });
}

// 表单验证
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#e74c3c';
            isValid = false;
        } else {
            input.style.borderColor = '#ddd';
        }
    });
    
    return isValid;
}

// 搜索功能
function searchBooks() {
    const searchInput = document.getElementById('search-input');
    const searchTerm = searchInput.value.trim();
    
    if (searchTerm) {
        window.location.href = `book_list.php?search=${encodeURIComponent(searchTerm)}`;
    }
}

// 分类筛选功能
function filterByCategory(categoryId) {
    window.location.href = `book_list.php?category=${categoryId}`;
}

// 分页功能
function goToPage(page) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('page', page);
    window.location.href = window.location.pathname + '?' + urlParams.toString();
}

// 批量操作功能
function selectAll() {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectAllCheckbox = document.getElementById('select-all');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

function performBulkAction(action) {
    const checkboxes = document.querySelectorAll('.item-checkbox:checked');
    const ids = Array.from(checkboxes).map(checkbox => checkbox.value);
    
    if (ids.length === 0) {
        alert('请选择要操作的项目');
        return;
    }
    
    if (confirm(`确定要${action === 'delete' ? '删除' : '批量处理'}选中的项目吗？`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = window.location.href;
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'bulk_action';
        actionInput.value = action;
        form.appendChild(actionInput);
        
        ids.forEach(id => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'ids[]';
            idInput.value = id;
            form.appendChild(idInput);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}

// 初始化页面功能
document.addEventListener('DOMContentLoaded', () => {
    // 初始化响应式导航
    const menuToggle = document.querySelector('.menu-toggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', toggleMenu);
    }
    
    // 初始化轮播图
    if (document.querySelector('.carousel')) {
        initCarousel();
    }
    
    // 初始化表单验证
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!validateForm(form)) {
                e.preventDefault();
                alert('请填写所有必填字段');
            }
        });
    });
    
    // 初始化搜索功能
    const searchBtn = document.getElementById('search-btn');
    const searchInput = document.getElementById('search-input');
    
    if (searchBtn) {
        searchBtn.addEventListener('click', searchBooks);
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                searchBooks();
            }
        });
    }
    
    // 初始化收藏按钮
    const collectBtns = document.querySelectorAll('.favorite-btn, .collect-btn');
    collectBtns.forEach(btn => {
        // 初始设置心形图标的颜色
        const heartIcon = btn.querySelector('i.fas.fa-heart');
        if (btn.classList.contains('active')) {
            heartIcon.style.color = '#e74c3c'; // 已收藏时红色
        } else {
            heartIcon.style.color = '#ccc'; // 未收藏时灰色
        }
        
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const bookId = btn.dataset.bookId;
            const userId = btn.dataset.userId;
            toggleCollection(bookId, userId, btn); // 传递按钮元素
        });
    });
    
    // 初始化批量操作
    const selectAllCheckbox = document.getElementById('select-all');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('click', selectAll);
    }
    
    // 初始化模态框
    const modal = document.getElementById('modal');
    const closeModal = document.querySelector('.close-modal');
    
    if (modal && closeModal) {
        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
        });
        
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    }
});

// 显示模态框
function showModal(content) {
    const modal = document.getElementById('modal');
    const modalContent = document.querySelector('.modal-content');
    
    if (modal && modalContent) {
        modalContent.innerHTML = content;
        modal.style.display = 'block';
    }
}

// 关闭模态框
function closeModal() {
    const modal = document.getElementById('modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// 平滑滚动
function smoothScroll(targetId) {
    const targetElement = document.getElementById(targetId);
    if (targetElement) {
        window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
        });
    }
}

// 数字格式化
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// 时间格式化
function formatTime(timeString) {
    const date = new Date(timeString);
    return date.toLocaleString();
}

// 字符截断功能
function truncateText(element, maxLength) {
    const text = element.textContent;
    if (text.length > maxLength) {
        element.textContent = text.substring(0, maxLength) + '...';
    }
}

// 图片懒加载
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => {
        observer.observe(img);
    });
}

// 初始化图片懒加载
document.addEventListener('DOMContentLoaded', lazyLoadImages);