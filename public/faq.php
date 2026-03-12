<?php
$page_title = 'FAQ';
require_once '../functions.php';

$faqs = getFAQs();
?>
<?php include '../includes/header.php'; ?>

<style>
.faq-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.faq-category {
    margin-bottom: 40px;
}
.faq-category h3 {
    color: #667eea;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}
.accordion-item {
    border: none;
    margin-bottom: 15px;
    border-radius: 10px !important;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}
.accordion-button {
    background: white;
    color: #333;
    font-weight: 500;
    padding: 20px;
}
.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.accordion-button:focus {
    box-shadow: none;
    border-color: transparent;
}
.accordion-body {
    padding: 25px;
    background: #f8f9fa;
}
.still-have-questions {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px;
    border-radius: 15px;
    text-align: center;
}
.search-box {
    max-width: 500px;
    margin: 0 auto 40px;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="faq-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Frequently Asked Questions</h1>
        <p class="lead">Find answers to common questions about our services</p>
    </div>
</section>

<!-- Search Box -->
<section class="py-4">
    <div class="container">
        <div class="search-box">
            <div class="input-group">
                <input type="text" class="form-control form-control-lg" id="faqSearch" placeholder="Search questions...">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Categories -->
<section class="py-4">
    <div class="container">
        <?php if (!empty($faqs)): ?>
            <?php 
            $categories = [];
            foreach ($faqs as $faq) {
                $categories[$faq['category']][] = $faq;
            }
            ?>
            
            <?php foreach ($categories as $category => $category_faqs): ?>
            <div class="faq-category" data-category="<?php echo $category; ?>">
                <h3><i class="fas fa-folder me-2"></i><?php echo ucfirst($category); ?></h3>
                <div class="accordion" id="accordion<?php echo $category; ?>">
                    <?php foreach ($category_faqs as $index => $faq): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $category . $index; ?>">
                                <i class="fas fa-question-circle me-3"></i>
                                <?php echo $faq['question']; ?>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $category . $index; ?>" class="accordion-collapse collapse <?php echo $index == 0 ? 'show' : ''; ?>" data-bs-parent="#accordion<?php echo $category; ?>">
                            <div class="accordion-body">
                                <?php echo nl2br($faq['answer']); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            
        <?php else: ?>
            <!-- Sample FAQs -->
            <div class="faq-category" data-category="general">
                <h3><i class="fas fa-folder me-2"></i>General Questions</h3>
                <div class="accordion" id="accordionGeneral">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                <i class="fas fa-question-circle me-3"></i>
                                What are your hospital visiting hours?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionGeneral">
                            <div class="accordion-body">
                                Visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM daily. Special arrangements can be made for critical care patients.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                <i class="fas fa-question-circle me-3"></i>
                                How do I book an appointment?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#accordionGeneral">
                            <div class="accordion-body">
                                You can book appointments online through our website after registering as a patient. You can also call our appointment desk at +94 81 123 4567.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                <i class="fas fa-question-circle me-3"></i>
                                Is there parking available?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#accordionGeneral">
                            <div class="accordion-body">
                                Yes, we have a free parking lot for patients and visitors with capacity for 100 vehicles.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="faq-category" data-category="appointments">
                <h3><i class="fas fa-folder me-2"></i>Appointments</h3>
                <div class="accordion" id="accordionAppointments">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                <i class="fas fa-question-circle me-3"></i>
                                How early should I arrive for my appointment?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse show" data-bs-parent="#accordionAppointments">
                            <div class="accordion-body">
                                Please arrive at least 15 minutes before your scheduled appointment time for registration.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                                <i class="fas fa-question-circle me-3"></i>
                                Can I cancel or reschedule my appointment?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#accordionAppointments">
                            <div class="accordion-body">
                                Yes, you can cancel or reschedule appointments through your patient dashboard or by calling our appointment desk at least 2 hours before the scheduled time.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="faq-category" data-category="medical">
                <h3><i class="fas fa-folder me-2"></i>Medical Records</h3>
                <div class="accordion" id="accordionMedical">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6">
                                <i class="fas fa-question-circle me-3"></i>
                                How can I access my medical records?
                            </button>
                        </h2>
                        <div id="collapse6" class="accordion-collapse collapse show" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                You can access your medical records through your patient dashboard after logging in. All records are securely stored and can be viewed or downloaded anytime.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7">
                                <i class="fas fa-question-circle me-3"></i>
                                Are my medical records private?
                            </button>
                        </h2>
                        <div id="collapse7" class="accordion-collapse collapse" data-bs-parent="#accordionMedical">
                            <div class="accordion-body">
                                Yes, we take patient privacy very seriously. All medical records are encrypted and accessible only to authorized medical staff and the patient.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Still Have Questions -->
<section class="py-5">
    <div class="container">
        <div class="still-have-questions">
            <i class="fas fa-question-circle fa-4x mb-4"></i>
            <h2 class="display-5 fw-bold mb-3">Still Have Questions?</h2>
            <p class="lead mb-4">Can't find the answer you're looking for? We're here to help.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="contact.php" class="btn btn-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Contact Us
                </a>
                <a href="tel:+94811234567" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone-alt me-2"></i>Call Us
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Search functionality
document.getElementById('faqSearch').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const faqItems = document.querySelectorAll('.accordion-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.accordion-button').textContent.toLowerCase();
        const answer = item.querySelector('.accordion-body').textContent.toLowerCase();
        
        if (question.includes(searchTerm) || answer.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show/hide categories based on visible items
    const categories = document.querySelectorAll('.faq-category');
    categories.forEach(category => {
        const visibleItems = category.querySelectorAll('.accordion-item[style="display: block;"]');
        if (visibleItems.length === 0 && searchTerm !== '') {
            category.style.display = 'none';
        } else {
            category.style.display = 'block';
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>