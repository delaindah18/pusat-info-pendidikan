<?php
require_once '../../config/config.php';
$page_title = "Kontak Kami";
?>
<?php include '../../includes/header.php'; ?>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <!-- Page Header -->
    <div class="page-header" style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;">Hubungi Kami</h1>
        <p style="color: var(--text-light); max-width: 600px; margin: 0 auto;">
            Hubungi kami untuk informasi lebih lanjut tentang pendidikan di Desa Ofa Padang Mahondang
        </p>
    </div>
    
    <div class="contact-container">
        <div class="contact-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
            <!-- Contact Information -->
            <div class="contact-info">
                <div class="info-section" style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; color: var(--primary-color); margin-bottom: 25px;">
                        <i class="fas fa-map-marker-alt" style="color: var(--secondary-color); margin-right: 10px;"></i>
                        Lokasi Kami
                    </h3>
                    <div class="info-content">
                        <p style="margin-bottom: 15px; line-height: 1.7;">
                            <strong>Pusat Informasi Pendidikan Desa</strong><br>
                            Jl. Pendidikan No. 1<br>
                            Ofa Padang Mahondang<br>
                            Kecamatan Pulo Rakyat<br>
                            Kabupaten Asahan<br>
                            Sumatera Utara 22753
                        </p>
                        
                        <!-- Map Placeholder -->
                        <div class="map-placeholder" style="height: 250px; background: #f0f0f0; border-radius: var(--border-radius); margin-top: 20px; display: flex; align-items: center; justify-content: center; color: var(--text-light);">
                            <div style="text-align: center;">
                                <i class="fas fa-map fa-3x" style="margin-bottom: 15px; opacity: 0.5;"></i>
                                <p>Peta Lokasi</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="info-section" style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; color: var(--primary-color); margin-bottom: 25px;">
                        <i class="fas fa-clock" style="color: var(--secondary-color); margin-right: 10px;"></i>
                        Jam Operasional
                    </h3>
                    <div class="info-content">
                        <div class="schedule-item" style="display: flex; justify-content: space-between; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                            <span>Senin - Kamis</span>
                            <span>08:00 - 16:00</span>
                        </div>
                        <div class="schedule-item" style="display: flex; justify-content: space-between; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                            <span>Jumat</span>
                            <span>08:00 - 11:30</span>
                        </div>
                        <div class="schedule-item" style="display: flex; justify-content: space-between; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                            <span>Sabtu</span>
                            <span>08:00 - 14:00</span>
                        </div>
                        <div class="schedule-item" style="display: flex; justify-content: space-between;">
                            <span>Minggu</span>
                            <span>Libur</span>
                        </div>
                    </div>
                </div>
                
                <div class="contact-methods">
                    <h3 style="font-size: 1.5rem; color: var(--primary-color); margin-bottom: 25px;">
                        <i class="fas fa-phone-alt" style="color: var(--secondary-color); margin-right: 10px;"></i>
                        Kontak Langsung
                    </h3>
                    <div class="contact-items">
                        <div class="contact-item" style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                            <div class="contact-icon" style="width: 50px; height: 50px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-phone" style="color: var(--secondary-color);"></i>
                            </div>
                            <div>
                                <h4 style="margin: 0 0 5px 0; color: var(--primary-color);">Telepon</h4>
                                <p style="margin: 0; color: var(--text-color);">(0621) 123456</p>
                            </div>
                        </div>
                        
                        <div class="contact-item" style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                            <div class="contact-icon" style="width: 50px; height: 50px; background: #e8f5e9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-envelope" style="color: #27ae60;"></i>
                            </div>
                            <div>
                                <h4 style="margin: 0 0 5px 0; color: var(--primary-color);">Email</h4>
                                <p style="margin: 0; color: var(--text-color);">info@pendidikan-desa.id</p>
                            </div>
                        </div>
                        
                        <div class="contact-item" style="display: flex; align-items: center; gap: 15px;">
                            <div class="contact-icon" style="width: 50px; height: 50px; background: #fff3e0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-comment-alt" style="color: #f39c12;"></i>
                            </div>
                            <div>
                                <h4 style="margin: 0 0 5px 0; color: var(--primary-color);">WhatsApp</h4>
                                <p style="margin: 0; color: var(--text-color);">+62 812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-section">
                <div class="form-card" style="background: var(--white); padding: 40px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                    <h3 style="font-size: 1.5rem; color: var(--primary-color); margin-bottom: 25px; text-align: center;">
                        Kirim Pesan kepada Kami
                    </h3>
                    
                    <form id="contactForm" method="POST" action="proses.php">
                        <div class="form-group">
                            <label for="nama" class="form-label">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama" class="form-control" required>
                            <div class="error-message" id="namaError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                            <div class="error-message" id="emailError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="subjek" class="form-label">Subjek *</label>
                            <input type="text" id="subjek" name="subjek" class="form-control" required>
                            <div class="error-message" id="subjekError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="pesan" class="form-label">Pesan *</label>
                            <textarea id="pesan" name="pesan" class="form-control" rows="6" required></textarea>
                            <div class="error-message" id="pesanError"></div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">
                                <i class="fas fa-paper-plane"></i> Kirim Pesan
                            </button>
                        </div>
                    </form>
                    
                    <div id="formMessage" style="display: none; margin-top: 20px;"></div>
                </div>
                
                <!-- FAQ Section -->
                <div class="faq-section" style="margin-top: 40px;">
                    <h3 style="font-size: 1.5rem; color: var(--primary-color); margin-bottom: 25px;">
                        <i class="fas fa-question-circle" style="color: var(--secondary-color); margin-right: 10px;"></i>
                        Pertanyaan Umum
                    </h3>
                    
                    <div class="faq-accordion">
                        <div class="faq-item" style="margin-bottom: 10px; border-radius: var(--border-radius); overflow: hidden;">
                            <button class="faq-question" style="width: 100%; padding: 15px 20px; background: #f8f9fa; border: none; text-align: left; font-family: 'Poppins', sans-serif; font-weight: 500; color: var(--primary-color); cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                                <span>Bagaimana cara mendaftar beasiswa?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-answer" style="padding: 0 20px; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                                <p style="padding: 15px 0; color: var(--text-color); line-height: 1.6;">
                                    Pendaftaran beasiswa dapat dilakukan melalui sekolah masing-masing atau langsung menghubungi kantor pusat informasi pendidikan. Formulir pendaftaran tersedia di halaman informasi beasiswa.
                                </p>
                            </div>
                        </div>
                        
                        <div class="faq-item" style="margin-bottom: 10px; border-radius: var(--border-radius); overflow: hidden;">
                            <button class="faq-question" style="width: 100%; padding: 15px 20px; background: #f8f9fa; border: none; text-align: left; font-family: 'Poppins', sans-serif; font-weight: 500; color: var(--primary-color); cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                                <span>Jam operasional layanan informasi?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-answer" style="padding: 0 20px; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                                <p style="padding: 15px 0; color: var(--text-color); line-height: 1.6;">
                                    Layanan informasi dibuka Senin-Kamis pukul 08:00-16:00, Jumat 08:00-11:30, dan Sabtu 08:00-14:00. Minggu dan hari libur nasional tutup.
                                </p>
                            </div>
                        </div>
                        
                        <div class="faq-item" style="margin-bottom: 10px; border-radius: var(--border-radius); overflow: hidden;">
                            <button class="faq-question" style="width: 100%; padding: 15px 20px; background: #f8f9fa; border: none; text-align: left; font-family: 'Poppins', sans-serif; font-weight: 500; color: var(--primary-color); cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                                <span>Bagaimana melaporkan masalah pendidikan?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-answer" style="padding: 0 20px; max-height: 0; overflow: hidden; transition: all 0.3s ease;">
                                <p style="padding: 15px 0; color: var(--text-color); line-height: 1.6;">
                                    Laporan dapat disampaikan melalui form kontak ini, telepon langsung, atau datang ke kantor kami. Pastikan menyertakan informasi yang jelas dan dokumen pendukung jika ada.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.contact-container {
    max-width: 1200px;
    margin: 0 auto;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
}

.contact-info .info-section {
    margin-bottom: 40px;
}

.contact-info .info-section:last-child {
    margin-bottom: 0;
}

.contact-methods .contact-items {
    margin-top: 20px;
}

.faq-item.active .faq-question {
    background: var(--secondary-color);
    color: white;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-item.active .faq-answer {
    max-height: 300px;
    border: 1px solid #eee;
    border-top: none;
}

@media (max-width: 992px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .form-card {
        padding: 30px;
    }
}
</style>

<script>
// FAQ Accordion
document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');
    
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const answer = this.nextElementSibling;
            
            // Close other FAQ items
            faqQuestions.forEach(otherQuestion => {
                if (otherQuestion !== this) {
                    const otherItem = otherQuestion.parentElement;
                    const otherAnswer = otherQuestion.nextElementSibling;
                    otherItem.classList.remove('active');
                    otherAnswer.style.maxHeight = '0';
                }
            });
            
            // Toggle current FAQ item
            if (faqItem.classList.contains('active')) {
                faqItem.classList.remove('active');
                answer.style.maxHeight = '0';
            } else {
                faqItem.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + 'px';
            }
        });
    });
    
    // Form Validation
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            clearErrors();
            
            // Validate form
            let isValid = true;
            
            // Validate name
            const nama = document.getElementById('nama');
            if (!nama.value.trim()) {
                showError('namaError', 'Nama lengkap wajib diisi');
                isValid = false;
            }
            
            // Validate email
            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email.value.trim()) {
                showError('emailError', 'Email wajib diisi');
                isValid = false;
            } else if (!emailRegex.test(email.value)) {
                showError('emailError', 'Format email tidak valid');
                isValid = false;
            }
            
            // Validate subject
            const subjek = document.getElementById('subjek');
            if (!subjek.value.trim()) {
                showError('subjekError', 'Subjek wajib diisi');
                isValid = false;
            }
            
            // Validate message
            const pesan = document.getElementById('pesan');
            if (!pesan.value.trim()) {
                showError('pesanError', 'Pesan wajib diisi');
                isValid = false;
            }
            
            if (isValid) {
                // Submit form via AJAX
                const formData = new FormData(this);
                
                fetch('proses.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    formMessage.style.display = 'block';
                    formMessage.className = 'alert alert-success';
                    formMessage.innerHTML = '<i class="fas fa-check-circle"></i> ' + data;
                    
                    // Reset form
                    contactForm.reset();
                    
                    // Hide message after 5 seconds
                    setTimeout(() => {
                        formMessage.style.display = 'none';
                    }, 5000);
                })
                .catch(error => {
                    formMessage.style.display = 'block';
                    formMessage.className = 'alert alert-error';
                    formMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan. Silakan coba lagi.';
                });
            }
        });
    }
    
    function showError(elementId, message) {
        const element = document.getElementById(elementId);
        if (element) {
            element.textContent = message;
            element.style.color = '#e74c3c';
            element.style.fontSize = '0.85rem';
            element.style.marginTop = '5px';
        }
    }
    
    function clearErrors() {
        const errorElements = document.querySelectorAll('.error-message');
        errorElements.forEach(element => {
            element.textContent = '';
        });
    }
});
</script>

<?php include '../../includes/footer.php'; ?>