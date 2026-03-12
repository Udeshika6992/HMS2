<?php
$page_title = 'Gallery';
require_once '../functions.php';

$images = getGalleryImages();
?>
<?php include '../includes/header.php'; ?>

<style>
.gallery-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    cursor: pointer;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.gallery-item img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.5s;
}
.gallery-item:hover img {
    transform: scale(1.1);
}
.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s;
}
.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}
.gallery-category {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(102, 126, 234, 0.9);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    z-index: 2;
}
.modal-image {
    width: 100%;
    max-height: 70vh;
    object-fit: contain;
}
.gallery-filter {
    margin-bottom: 30px;
}
.filter-btn {
    background: none;
    border: 2px solid #667eea;
    color: #667eea;
    padding: 8px 20px;
    border-radius: 25px;
    margin: 0 5px 10px;
    transition: all 0.3s;
}
.filter-btn:hover,
.filter-btn.active {
    background: #667eea;
    color: white;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="gallery-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Our Gallery</h1>
        <p class="lead">Take a virtual tour of our hospital facilities</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-5">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="text-center gallery-filter">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="facility">Facilities</button>
            <button class="filter-btn" data-filter="department">Departments</button>
            <button class="filter-btn" data-filter="staff">Staff</button>
            <button class="filter-btn" data-filter="equipment">Equipment</button>
        </div>
        
        <!-- Gallery Grid -->
        <div class="row gallery-grid">
            <?php if (!empty($images)): ?>
                <?php foreach ($images as $image): ?>
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="<?php echo $image['category']; ?>">
                    <div class="gallery-item" onclick="openModal('<?php echo $image['image_path']; ?>', '<?php echo $image['title']; ?>')">
                        <img src="../assets/images/gallery/<?php echo $image['image_path']; ?>" alt="<?php echo $image['title']; ?>">
                        <span class="gallery-category"><?php echo ucfirst($image['category']); ?></span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1"><?php echo $image['title']; ?></h5>
                            <p class="mb-0 small"><?php echo $image['description']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Sample Gallery Images -->
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="facility">
                    <div class="gallery-item" onclick="openModal('facility1.jpg', 'Hospital Building')">
                        <img src="https://via.placeholder.com/400x300/667eea/ffffff?text=Hospital+Building" alt="Hospital Building">
                        <span class="gallery-category">Facility</span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1">Hospital Building</h5>
                            <p class="mb-0 small">Main hospital building with modern architecture</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="department">
                    <div class="gallery-item" onclick="openModal('department1.jpg', 'Emergency Department')">
                        <img src="https://via.placeholder.com/400x300/764ba2/ffffff?text=Emergency+Dept" alt="Emergency Department">
                        <span class="gallery-category">Department</span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1">Emergency Department</h5>
                            <p class="mb-0 small">24/7 emergency care facility</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="staff">
                    <div class="gallery-item" onclick="openModal('staff1.jpg', 'Medical Team')">
                        <img src="https://via.placeholder.com/400x300/ff6b6b/ffffff?text=Medical+Team" alt="Medical Team">
                        <span class="gallery-category">Staff</span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1">Medical Team</h5>
                            <p class="mb-0 small">Our dedicated team of doctors and nurses</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="equipment">
                    <div class="gallery-item" onclick="openModal('equipment1.jpg', 'MRI Scanner')">
                        <img src="https://via.placeholder.com/400x300/4ecdc4/ffffff?text=MRI+Scanner" alt="MRI Scanner">
                        <span class="gallery-category">Equipment</span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1">MRI Scanner</h5>
                            <p class="mb-0 small">State-of-the-art diagnostic equipment</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="facility">
                    <div class="gallery-item" onclick="openModal('facility2.jpg', 'Patient Ward')">
                        <img src="https://via.placeholder.com/400x300/45b7d1/ffffff?text=Patient+Ward" alt="Patient Ward">
                        <span class="gallery-category">Facility</span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1">Patient Ward</h5>
                            <p class="mb-0 small">Comfortable and clean patient rooms</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 gallery-item-col" data-category="department">
                    <div class="gallery-item" onclick="openModal('department2.jpg', 'Operation Theater')">
                        <img src="https://via.placeholder.com/400x300/f9ca24/ffffff?text=Operation+Theater" alt="Operation Theater">
                        <span class="gallery-category">Department</span>
                        <div class="gallery-overlay">
                            <h5 class="mb-1">Operation Theater</h5>
                            <p class="mb-0 small">Modern surgical facilities</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modal for Image View -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-0">
                <img src="" alt="" class="modal-image" id="modalImage">
            </div>
            <div class="modal-footer">
                <h5 id="modalTitle" class="me-auto"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
        </div>
    </div>
</div>

<script>
// Gallery Filter
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item-col');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            galleryItems.forEach(item => {
                if (filter === 'all' || item.dataset.category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});

// Modal Function
function openModal(imagePath, title) {
    const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
    document.getElementById('modalImage').src = '../assets/images/gallery/' + imagePath;
    document.getElementById('modalTitle').textContent = title;
    modal.show();
}
</script>

<?php include '../includes/footer.php'; ?>