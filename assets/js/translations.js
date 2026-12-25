(() => {
  'use strict';

  const entries = [
    ['nav.home', 'Beranda', 'Home'],
    ['nav.services', 'Layanan', 'Services'],
    ['nav.templates', 'Template CV', 'Templates'],
    ['nav.howLowercase', 'Cara Pemesanan', 'How it works'],
    ['nav.pricing', 'Harga', 'Pricing'],
    ['nav.how', 'Cara Pemesanan', 'How It Works'],
    ['nav.contact', 'Kontak', 'Contact'],
    ['nav.create', 'Buat CV Sekarang', 'Create Your CV'],
    ['nav.explore', 'Jelajahi Template', 'Explore Templates'],
    ['nav.browse', 'Lihat semua template', 'Browse all templates'],
    ['nav.backHome', 'Kembali ke Beranda', 'Back to Home'],
    ['nav.back', 'Kembali', 'Back'],
    ['nav.openMenu', 'Buka menu', 'Open menu'],
    ['nav.adminOpen', 'Buka navigasi', 'Open navigation'],
    ['nav.adminClose', 'Tutup navigasi', 'Close navigation'],
    ['nav.main', 'Navigasi utama', 'Main navigation'],
    ['brand.studio', 'STUDIO CV BUATAN MANUSIA', 'HUMAN-CRAFTED CV STUDIO'],
    ['title.home', 'CVORA — CV Profesional, Dibuat Secara Personal.', 'CVORA — Professional CV, Personally Crafted.'],
    ['title.order', 'Pesan CV Anda — CVORA', 'Order Your CV — CVORA'],
    ['title.status', 'Cek Status Pesanan — CVORA', 'Check Order Status — CVORA'],
    ['title.admin', 'Dashboard Admin — CVORA', 'Admin Dashboard — CVORA'],
    ['title.adminLogin', 'Login Admin — CVORA', 'Admin Login — CVORA'],
    ['title.orderError', 'Pesanan — CVORA', 'Order — CVORA'],
    ['title.paymentError', 'Pembayaran — CVORA', 'Payment — CVORA'],
    ['home.metaDescription', 'Jasa pembuatan CV profesional oleh manusia dengan harga terjangkau.', 'Professional CVs, personally crafted by real people at an affordable price.'],

    ['home.service', 'Jasa Pembuatan CV Profesional', 'Professional CV Creation Service'],
    ['home.headlineStart', 'Karier Anda Layak Mendapatkan', 'Your Career Deserves a'],
    ['home.headlineEnd', 'CV yang Lebih Baik.', 'Better CV.'],
    ['home.lead', 'CV profesional, dibuat secara personal oleh manusia dengan harga terjangkau.', 'Professional CV, personally crafted by real people at an affordable price.'],
    ['home.description', 'Setiap perjalanan karier memiliki cerita. Kami membantu menyusunnya menjadi CV profesional yang menarik, rapi, dan sesuai dengan kebutuhanmu.', 'Every career journey has a story. We help shape it into a polished, professional CV tailored to your needs.'],
    ['home.quality', 'Kualitas Profesional', 'Professional Quality'],
    ['home.affordable', 'Harga Terjangkau', 'Affordable Price'],
    ['home.humanTouch', 'Sentuhan Manusia', 'Human Touch'],
    ['home.visualLabel', 'Dibuat untuk kisah Anda', 'Made for your story'],
    ['home.visualDetail', 'Dirancang dengan cermat, oleh manusia.', 'Thoughtfully crafted, by real people.'],
    ['home.visualCaption', 'Desain yang matang. Sentuhan personal.', 'Considered design. Personal touch.'],
    ['home.showcaseAria', 'Pratinjau CV profesional dari CVORA', 'Professional CV previews from CVORA'],
    ['home.showcaseCaption', 'Setiap desain punya cerita.', 'Every design tells a story.'],
    ['home.showcaseFallbackTitle', 'Cerita karier Anda, ditata dengan penuh perhatian.', 'Your career story, thoughtfully shaped.'],
    ['home.showcaseFallbackDescription', 'Contoh CV pilihan akan tampil di sini saat showcase diaktifkan.', 'Selected CV examples will appear here when the showcase is enabled.'],
    ['preview.title', 'Pratinjau CV', 'CV Preview'],
    ['preview.eyebrow', 'TEMPLATE CVORA', 'CVORA TEMPLATE'],
    ['preview.category', 'Kategori', 'Category'],
    ['preview.description', 'Deskripsi', 'Description'],
    ['preview.price', 'Harga Template', 'Template Price'],
    ['preview.choose', 'Pilih Template Ini', 'Choose This Template'],
    ['preview.close', 'Tutup Preview', 'Close Preview'],
    ['preview.closeLabel', 'Tutup pratinjau', 'Close preview'],
    ['preview.zoomIn', 'Perbesar gambar', 'Enlarge image'],
    ['preview.zoomOut', 'Sesuaikan ukuran', 'Fit image'],
    ['preview.imageError', 'Gambar preview tidak dapat dimuat.', 'The preview image could not be loaded.'],
    ['home.visualAlt', 'Pratinjau desain CV profesional', 'A preview of professionally crafted CV designs'],
    ['home.profile', 'PROFIL', 'PROFILE'],
    ['home.experience', 'PENGALAMAN', 'EXPERIENCE'],
    ['home.education', 'PENDIDIKAN', 'EDUCATION'],
    ['home.skills', 'KEAHLIAN', 'SKILLS'],
    ['home.promise', 'Janji CVORA', 'CVORA promise'],
    ['home.promiseDesign', 'Desain penuh perhatian', 'Thoughtful design'],
    ['home.promiseExpertise', 'Keahlian manusia', 'Real human expertise'],
    ['home.promiseNext', 'Siap untuk langkah berikutnya', 'Made for your next step'],
    ['home.difference', 'Keunggulan CVORA', 'The CVORA difference'],
    ['home.why', 'Mengapa memilih CVORA?', 'Why choose CVORA?'],
    ['home.whyLead', 'CV yang lebih baik dimulai dari orang-orang yang meluangkan waktu untuk memahami perjalanan Anda.', 'A better CV starts with people who take the time to understand your journey.'],
    ['home.humanMade', '100% Dibuat Manusia', '100% Human-Made'],
    ['home.humanMadeDesc', 'Setiap CV dikerjakan langsung oleh manusia, bukan hasil pembuatan otomatis AI.', 'Every CV is crafted by a real person, never automatically generated by AI.'],
    ['home.affordableDesc', 'Harga terjangkau dengan kualitas desain profesional dan perhatian penuh.', 'Affordable pricing with professional design and thoughtful care.'],
    ['home.proDesign', 'Desain Profesional', 'Professional Design'],
    ['home.proDesignDesc', 'Desain CV modern, rapi, dan dipilih sesuai kebutuhan karier Anda.', 'Modern, polished CV designs selected for your career needs.'],
    ['home.personalized', 'Layanan Personal', 'Personalized Service'],
    ['home.personalizedDesc', 'CV dirancang untuk informasi, pengalaman, dan tujuan unik setiap pelanggan.', 'Each CV is tailored to your information, experience, and individual goals.'],
    ['home.findFormat', 'Temukan format Anda', 'Find your format'],
    ['home.templatesTitle', 'Template untuk tujuan Anda.', 'Templates with purpose.'],
    ['home.templatesLead', 'Kesan pertama yang tepat untuk setiap langkah berikutnya.', 'A thoughtful first impression for every kind of next step.'],
    ['home.templateChoose', 'Pilih', 'Choose'],
    ['home.cvPreview', 'Pratinjau CV', 'CV preview'],
    ['home.professionalTemplate', 'Template profesional', 'A polished, professional CV format made to present your story.'],
    ['home.templateDescription', 'Template %s untuk tampilan CV yang profesional.', 'The %s template offers a polished, professional CV design.'],
    ['home.selectTemplate', 'Pilih Template', 'Select Template'],
    ['home.noTemplates', 'Template baru akan segera tersedia. Silakan hubungi kami untuk bantuan.', 'New templates are coming soon. Please contact us for help.'],
    ['home.pricingEyebrow', 'Harga sederhana dan transparan', 'Simple, honest pricing'],
    ['home.pricingTitle', 'Kualitas profesional. Harga wajar.', 'Professional work. Fair prices.'],
    ['home.pricingLead', 'Harga jelas sejak awal. Pilih layanan yang sesuai dengan langkah karier Anda.', 'Clear pricing from the start. Choose the service that fits your next career step.'],
    ['home.serviceKicker', 'LAYANAN CVORA', 'CVORA SERVICE'],
    ['home.serviceIndonesia', 'CV Bahasa Indonesia', 'CV in Indonesian'],
    ['home.serviceEnglish', 'CV Bahasa Inggris', 'CV in English'],
    ['home.serviceIndonesiaDesc', 'CV profesional dalam bahasa Indonesia yang jelas dan menarik.', 'A clear, compelling professional CV in Indonesian.'],
    ['home.serviceEnglishDesc', 'CV berbahasa Inggris untuk melamar pekerjaan lokal maupun internasional.', 'An English CV for local and international job applications.'],
    ['home.serviceAtsDesc', 'Format CV yang mudah dibaca sistem seleksi dan rekrutmen otomatis.', 'An ATS-friendly CV format that is easy for recruitment systems to read.'],
    ['home.categoryProfessional', 'Profesional', 'Professional'],
    ['home.categoryModern', 'Modern', 'Modern'],
    ['home.categoryAts', 'Ramah ATS', 'ATS Friendly'],
    ['home.categoryCreative', 'Kreatif', 'Creative'],
    ['home.templateNote', 'Template dipilih secara terpisah. Total harga ditampilkan sebelum konfirmasi pesanan.', 'Templates are selected separately. Your total is shown before you confirm your order.'],
    ['home.smoothProcess', 'Proses yang mudah', 'A smooth process'],
    ['home.processTitle', 'Kisah Anda, dirangkai dengan cermat.', 'Your story, thoughtfully shaped.'],
    ['home.step1', 'Pilih template', 'Choose your template'],
    ['home.step1Desc', 'Pilih desain yang terasa tepat untuk tujuan dan perjalanan Anda.', 'Choose a design that fits your goals and career journey.'],
    ['home.step2', 'Ceritakan tentang diri Anda', 'Tell us about you'],
    ['home.step2Desc', 'Bagikan informasi, pengalaman, dan aspirasi melalui formulir.', 'Share your details, experience, and aspirations in the form.'],
    ['home.step3', 'Dibuat oleh tim kami', 'Crafted by our team'],
    ['home.step3Desc', 'Tim kami menyusun setiap detail secara personal dan profesional.', 'Our team shapes every detail with a personal, professional touch.'],
    ['home.step4', 'Siap untuk langkah berikutnya', 'Ready for what’s next'],
    ['home.step4Desc', 'Terima CV PDF Anda dan sampaikan bila memerlukan revisi.', 'Receive your CV as a PDF and let us know if you need a revision.'],
    ['home.nextChapter', 'Babak berikutnya dimulai di sini', 'Your next chapter starts here'],
    ['home.storyTitle', 'Mari ceritakan perjalanan karier Anda dengan baik.', 'Let’s tell your career story well.'],
    ['home.promiseLine', 'Kualitas Profesional. Harga Terjangkau. Sentuhan Manusia.', 'Professional Quality. Affordable Price. Human Touch.'],
    ['home.explore', 'Jelajahi', 'Explore'],
    ['home.getInTouch', 'Hubungi kami', 'Get in touch'],
    ['home.email', 'Email CVORA', 'Email CVORA'],
    ['home.footerDescription', 'Kami membantu Anda menyajikan perjalanan profesional melalui CV yang dirancang dengan penuh perhatian oleh manusia, dengan harga terjangkau.', 'We help you present your professional journey through thoughtfully crafted CVs, made by real people at affordable prices.'],
    ['home.copyright', '© 2026 CVORA. Hak Cipta Dilindungi.', '© 2026 CVORA. All Rights Reserved.'],

    ['order.introEyebrow', '100% Dibuat Manusia', '100% Human-Made'],
    ['order.headline', 'CV Anda dimulai dari kisah Anda.', 'Your CV starts with your story.'],
    ['order.intro', 'Bagikan perjalanan Anda. Tim CVORA akan membantu menyusunnya menjadi CV profesional yang dibuat secara personal.', 'Share your journey. The CVORA team will shape it into a professional CV, crafted just for you.'],
    ['order.progress', 'Tahap formulir', 'Form steps'],
    ['order.successTitle', 'Pesanan berhasil diterima.', 'Your order has been received.'],
    ['order.successNumber', 'Nomor pesanan Anda:', 'Your order number:'],
    ['order.saveNumber', 'Simpan nomor ini untuk mengecek status pesanan.', 'Save this number to check your order status.'],
    ['order.formTitle', 'Form Pemesanan CV', 'CV Order Form'],
    ['order.information', 'Informasi Pemesanan', 'Order Information'],
    ['order.fullName', 'Nama lengkap', 'Full Name'],
    ['order.whatsapp', 'Nomor WhatsApp', 'WhatsApp Number'],
    ['order.email', 'Email', 'Email'],
    ['order.cvLanguage', 'Pilihan bahasa CV', 'CV Language'],
    ['order.chooseLanguage', 'Pilih bahasa', 'Choose a language'],
    ['order.indonesian', 'Bahasa Indonesia', 'Indonesian'],
    ['order.english', 'Bahasa Inggris', 'English'],
    ['order.languageValueId', 'Indonesia', 'Indonesian'],
    ['order.languageValueEn', 'Inggris', 'English'],
    ['order.languageValueId', 'Indonesia', 'Indonesian'],
    ['order.languageValueEn', 'Inggris', 'English'],
    ['order.template', 'Pilihan template', 'Choose Template'],
    ['order.chooseTemplate', 'Pilih template', 'Choose a template'],
    ['order.templatePrice', 'Harga template:', 'Template price:'],
    ['order.additionalService', 'Layanan tambahan', 'Additional service'],
    ['order.chooseService', 'Pilih layanan tambahan', 'Choose an additional service'],
    ['order.priceSummary', 'Ringkasan Harga', 'Price Summary'],
    ['order.servicePrice', 'Layanan tambahan:', 'Additional service:'],
    ['order.discount', 'Diskon:', 'Discount:'],
    ['order.total', 'Total:', 'Total:'],
    ['order.notes', 'Catatan tambahan', 'Additional notes'],
    ['order.personalData', 'Data Pribadi', 'Personal Details'],
    ['order.birthPlace', 'Tempat lahir', 'Place of birth'],
    ['order.birthDate', 'Tanggal lahir', 'Date of birth'],
    ['order.address', 'Alamat', 'Address'],
    ['order.phone', 'Nomor telepon', 'Phone Number'],
    ['order.linkedin', 'LinkedIn (opsional)', 'LinkedIn (optional)'],
    ['order.education', 'Pendidikan', 'Education'],
    ['order.institution', 'Nama sekolah/universitas', 'School/University Name'],
    ['order.major', 'Jurusan', 'Major'],
    ['order.startYear', 'Tahun masuk', 'Start Year'],
    ['order.endYear', 'Tahun lulus', 'Graduation Year'],
    ['order.delete', 'Hapus', 'Remove'],
    ['order.addEducation', '+ Tambah Pendidikan', '+ Add Education'],
    ['order.work', 'Pengalaman Kerja', 'Work Experience'],
    ['order.company', 'Nama perusahaan', 'Company Name'],
    ['order.position', 'Posisi', 'Position'],
    ['order.startDate', 'Tahun mulai', 'Start Year'],
    ['order.endDate', 'Tahun selesai', 'End Year'],
    ['order.now', 'Sekarang', 'Present'],
    ['order.workDescription', 'Deskripsi pekerjaan', 'Job Description'],
    ['order.addWork', '+ Tambah Pengalaman', '+ Add Experience'],
    ['order.skills', 'Keahlian', 'Skills'],
    ['order.hardSkills', 'Keahlian Teknis', 'Hard Skills'],
    ['order.hardSkillsLowercase', 'Keahlian Teknis', 'Hard skills'],
    ['order.softSkills', 'Keahlian Interpersonal', 'Soft Skills'],
    ['order.softSkillsLowercase', 'Keahlian Interpersonal', 'Soft skills'],
    ['order.languages', 'Kemampuan bahasa', 'Languages'],
    ['order.certificates', 'Sertifikat (opsional)', 'Certificates (optional)'],
    ['order.hardPlaceholder', 'Contoh: Microsoft Excel, PHP, Desain Grafis', 'Example: Microsoft Excel, PHP, Graphic Design'],
    ['order.softPlaceholder', 'Contoh: Komunikasi, kepemimpinan', 'Example: Communication, leadership'],
    ['order.photoDocuments', 'Foto dan Dokumen', 'Photo and Documents'],
    ['order.profilePhoto', 'Foto profil (JPG/PNG/WebP, maks 3 MB)', 'Profile photo (JPG/PNG/WebP, max 3 MB)'],
    ['order.oldCv', 'CV lama (PDF, maks 5 MB)', 'Previous CV (PDF, max 5 MB)'],
    ['order.supporting', 'Dokumen pendukung (PDF/JPG/PNG, maks 5 MB)', 'Supporting documents (PDF/JPG/PNG, max 5 MB)'],
    ['order.confirmation', 'Konfirmasi', 'Confirmation'],
    ['order.nameLabel', 'Nama:', 'Name:'],
    ['order.languageLabel', 'Bahasa:', 'Language:'],
    ['order.templateLabel', 'Template:', 'Template:'],
    ['order.serviceLabel', 'Layanan:', 'Service:'],
    ['order.totalPayment', 'Total pembayaran:', 'Total payment:'],
    ['order.agreement', 'Saya memastikan seluruh data yang diberikan sudah benar.', 'I confirm that all the information I provided is correct.'],
    ['order.preview', 'Pratinjau Data', 'Preview Details'],
    ['order.continuePayment', 'Lanjut ke Pembayaran', 'Continue to Payment'],
    ['order.footer', 'CVORA · CV Profesional, Dibuat Secara Personal.', 'CVORA · Professional CV, Personally Crafted.'],

    ['payment.secure', 'Pembayaran Aman', 'Secure Payment'],
    ['payment.title', 'Pembayaran Pesanan', 'Order Payment'],
    ['payment.thanks', 'Terima kasih! Bukti pembayaran Anda berhasil dikirim dan sedang menunggu verifikasi admin.', 'Thank you! Your payment proof was submitted and is waiting for admin verification.'],
    ['payment.rejected', 'Bukti pembayaran perlu diperbaiki.', 'Your payment proof needs correction.'],
    ['payment.adminNote', 'Catatan admin:', 'Admin note:'],
    ['payment.waiting', 'Bukti pembayaran diterima dan sedang menunggu verifikasi admin.', 'Payment proof received and awaiting admin verification.'],
    ['payment.paid', 'Pembayaran telah diverifikasi. Pesanan Anda dapat dilanjutkan ke proses pembuatan CV.', 'Your payment has been verified. Your order can proceed to CV creation.'],
    ['payment.details', 'Rincian Pesanan', 'Order Summary'],
    ['payment.name', 'Nama', 'Name'],
    ['payment.orderNumber', 'Nomor Order', 'Order Number'],
    ['payment.cvLanguage', 'Bahasa CV', 'CV Language'],
    ['payment.template', 'Template', 'Template'],
    ['payment.templateDeleted', 'Template dihapus', 'Template removed'],
    ['payment.templatePrice', 'Harga Template', 'Template Price'],
    ['payment.additional', 'Layanan Tambahan', 'Additional Service'],
    ['payment.discount', 'Diskon', 'Discount'],
    ['payment.total', 'Total Pembayaran', 'Total Payment'],
    ['payment.scan', 'Pindai QRIS untuk Melakukan Pembayaran', 'Scan QRIS to Pay'],
    ['payment.merchant', 'Merchant:', 'Merchant:'],
    ['payment.enlarge', 'Perbesar QRIS', 'Enlarge QRIS'],
    ['payment.qrisAlt', 'QRIS resmi merchant', 'Official merchant QRIS'],
    ['payment.amount', 'Nominal yang harus dibayar', 'Amount Due'],
    ['payment.step1', 'Buka aplikasi mobile banking atau e-wallet.', 'Open your mobile banking or e-wallet app.'],
    ['payment.step2', 'Pilih menu Scan QRIS.', 'Choose the Scan QRIS menu.'],
    ['payment.step3', 'Pindai QRIS yang tersedia.', 'Scan the displayed QRIS code.'],
    ['payment.step4', 'Periksa nominal pembayaran sebelum melanjutkan.', 'Check the payment amount before proceeding.'],
    ['payment.step5', 'Selesaikan pembayaran, lalu unggah bukti di bawah.', 'Complete the payment, then upload your proof below.'],
    ['payment.unavailable', 'Pembayaran QRIS belum tersedia. Silakan hubungi admin; pesanan Anda tetap tersimpan.', 'QRIS payment is not available yet. Please contact the admin; your order is still saved.'],
    ['payment.proofSent', 'Bukti Pembayaran Terkirim', 'Payment Proof Submitted'],
    ['payment.proofAlt', 'Bukti pembayaran Anda', 'Your payment proof'],
    ['payment.uploadProof', 'Unggah Bukti Pembayaran', 'Upload Payment Proof'],
    ['payment.screenshot', 'Screenshot bukti pembayaran (JPG, JPEG, PNG; maks. 5 MB)', 'Payment screenshot (JPG, JPEG, PNG; max 5 MB)'],
    ['payment.submitProof', 'Kirim Bukti Pembayaran', 'Submit Payment Proof'],
    ['payment.notFound', 'Halaman pembayaran tidak ditemukan.', 'Payment page not found.'],
    ['payment.notAllowed', 'Pesanan ini tidak dapat menerima bukti pembayaran saat ini.', 'This order cannot accept payment proof right now.'],
    ['payment.notReady', 'Pembayaran QRIS sedang tidak tersedia.', 'QRIS payment is currently unavailable.'],
    ['payment.chooseProof', 'Pilih gambar bukti pembayaran terlebih dahulu.', 'Please select a payment proof image first.'],
    ['payment.changed', 'Status pembayaran berubah. Muat ulang halaman dan coba kembali.', 'Payment status changed. Reload the page and try again.'],
    ['payment.saveFailed', 'Bukti pembayaran gagal disimpan. Silakan coba kembali.', 'Could not save payment proof. Please try again.'],
    ['payment.back', 'Kembali ke pembayaran', 'Back to Payment'],
    ['orderSubmit.invalid', 'Pastikan seluruh data wajib dan persetujuan telah diisi.', 'Please complete all required fields and confirm your information.'],
    ['orderSubmit.templateUnavailable', 'Template tidak tersedia. Silakan pilih template aktif.', 'This template is unavailable. Please choose an active template.'],
    ['orderSubmit.serviceUnavailable', 'Layanan tidak tersedia. Silakan pilih layanan yang aktif.', 'This service is unavailable. Please choose an active service.'],
    ['orderSubmit.totalInvalid', 'Total pembayaran tidak valid.', 'The payment total is invalid.'],
    ['orderSubmit.back', 'Kembali ke formulir', 'Back to Form'],
    ['status.title', 'Cek Status Pesanan', 'Check Order Status'],
    ['status.orderNumber', 'Nomor Order', 'Order Number'],
    ['status.placeholder', 'Contoh: CV-20261223-ABC123', 'Example: CV-20261223-ABC123'],
    ['status.check', 'Cek Status', 'Check Status'],
    ['status.notFound', 'Nomor pesanan tidak ditemukan.', 'Order number not found.'],
    ['status.received', 'Pesanan Diterima', 'Order Received'],
    ['status.awaitingPayment', 'Menunggu Pembayaran', 'Awaiting Payment'],
    ['status.waitingVerification', 'Menunggu Verifikasi', 'Awaiting Verification'],
    ['status.processing', 'Sedang Diproses', 'Processing'],
    ['status.revision', 'Perlu Revisi', 'Revision Required'],
    ['status.completed', 'Selesai', 'Completed'],
    ['status.updated', 'Diperbarui:', 'Updated:'],
    ['status.label', 'Status:', 'Status:'],
    ['status.newOrder', 'Pesanan Diterima', 'Order Received'],
    ['status.unpaid', 'Menunggu Pembayaran', 'Awaiting Payment'],
    ['status.paid', 'Lunas', 'Paid'],
    ['status.waiting', 'Menunggu Verifikasi', 'Waiting Verification'],
    ['status.rejected', 'Ditolak', 'Rejected'],
    ['status.processingState', 'Sedang Diproses', 'Processing'],
    ['status.revisionState', 'Perlu Revisi', 'Revision'],

    ['admin.dashboard', 'Dasbor', 'Dashboard'],
    ['admin.orders', 'Manajemen Pesanan', 'Order Management'],
    ['admin.templates', 'Manajemen Template', 'Template Management'],
    ['admin.heroShowcase', 'Pengelolaan Showcase Hero', 'Hero Showcase Management'],
    ['admin.pricing', 'Pengaturan Harga', 'Pricing Settings'],
    ['admin.payments', 'Pengaturan Pembayaran', 'Payment Settings'],
    ['admin.logout', 'Keluar', 'Log Out'],
    ['admin.hello', 'CVORA Studio · Halo,', 'CVORA Studio · Hello,'],
    ['admin.helloShort', 'Halo,', 'Hello,'],
    ['admin.totalOrders', 'Total Pesanan', 'Total Orders'],
    ['admin.newOrders', 'Pesanan Baru', 'New Orders'],
    ['admin.processing', 'Sedang Diproses', 'In Progress'],
    ['admin.completed', 'Pesanan Selesai', 'Completed Orders'],
    ['admin.recent', 'Pesanan Terbaru', 'Recent Orders'],
    ['admin.seeAll', 'Lihat semua', 'View All'],
    ['admin.orderId', 'ID Order', 'Order ID'],
    ['admin.customer', 'Pelanggan', 'Customer'],
    ['admin.customerName', 'Nama Pelanggan', 'Customer Name'],
    ['admin.cvType', 'Jenis CV', 'CV Type'],
    ['admin.date', 'Tanggal', 'Date'],
    ['admin.status', 'Status', 'Status'],
    ['admin.action', 'Aksi', 'Actions'],
    ['admin.detail', 'Detail', 'Details'],
    ['admin.noOrders', 'Belum ada pesanan.', 'No orders yet.'],
    ['admin.orderNotFound', 'Pesanan tidak ditemukan.', 'Order not found.'],
    ['admin.download', 'Unduh Data', 'Download Data'],
    ['admin.search', 'Cari nama, WhatsApp, atau ID', 'Search name, WhatsApp, or ID'],
    ['admin.allStatuses', 'Semua status pesanan', 'All order statuses'],
    ['admin.filter', 'Filter', 'Filter'],
    ['admin.totalPayment', 'Total Pembayaran', 'Total Payment'],
    ['admin.paymentProof', 'Bukti Pembayaran', 'Payment Proof'],
    ['admin.paymentStatus', 'Status Pembayaran', 'Payment Status'],
    ['admin.orderStatus', 'Status Pesanan', 'Order Status'],
    ['admin.noProof', 'Belum ada', 'Not submitted'],
    ['admin.viewDownload', 'Lihat / Unduh', 'View / Download'],
    ['admin.detailVerify', 'Detail / Verifikasi', 'Details / Verify'],
    ['admin.noResults', 'Tidak ada pesanan ditemukan.', 'No orders found.'],
    ['admin.deleted', 'Pesanan berhasil dihapus.', 'Order deleted successfully.'],
    ['admin.templateName', 'Nama Template', 'Template Name'],
    ['admin.category', 'Kategori Template', 'Template Category'],
    ['admin.previewImage', 'Gambar preview (JPG/PNG/WebP, maks 3 MB)', 'Preview image (JPG/PNG/WebP, max 3 MB)'],
    ['admin.previewImageNew', 'Gambar preview baru', 'New preview image'],
    ['admin.templatePrice', 'Harga Template (Rp)', 'Template Price (Rp)'],
    ['admin.sort', 'Urutan', 'Sort Order'],
    ['admin.activeStatus', 'Status', 'Status'],
    ['admin.active', 'Aktif', 'Active'],
    ['admin.inactive', 'Nonaktif', 'Inactive'],
    ['admin.inactiveSuffix', '— Nonaktif', '— Inactive'],
    ['admin.description', 'Deskripsi template', 'Template Description'],
    ['admin.addTemplate', 'Tambah Template', 'Add Template'],
    ['admin.price', 'Harga', 'Price'],
    ['admin.priceRp', 'Harga (Rp)', 'Price (Rp)'],
    ['admin.nameCategory', 'Nama / Kategori', 'Name / Category'],
    ['admin.editDelete', 'Edit / Hapus', 'Edit / Delete'],
    ['admin.edit', 'Edit', 'Edit'],
    ['admin.saveChanges', 'Simpan Perubahan', 'Save Changes'],
    ['admin.delete', 'Hapus', 'Delete'],
    ['admin.noTemplates', 'Belum ada template.', 'No templates yet.'],
    ['admin.templateAdded', 'Template berhasil ditambahkan.', 'Template added successfully.'],
    ['admin.templateUpdated', 'Template berhasil diperbarui.', 'Template updated successfully.'],
    ['admin.templateDeleted', 'Template berhasil dihapus.', 'Template deleted successfully.'],
    ['admin.templateInvalid', 'Template tidak valid.', 'Invalid template.'],
    ['admin.templatePriceInvalid', 'Masukkan harga template berupa angka Rupiah yang valid.', 'Enter a valid template price in Rupiah.'],
    ['admin.templateFieldsInvalid', 'Nama, kategori, dan urutan template harus valid.', 'Enter a valid name, category, and sort order.'],
    ['admin.actionInvalid', 'Aksi tidak dikenali.', 'Unknown action.'],
    ['admin.heroSettingsTitle', 'Pengaturan Hero Showcase', 'Hero Showcase Settings'],
    ['admin.heroMaxItems', 'Maksimal CV yang ditampilkan', 'Maximum CVs to display'],
    ['admin.heroDisplay', 'Tampilan Hero Showcase', 'Hero Showcase Display'],
    ['admin.showcaseHelp', 'Jika gambar preview tidak diunggah, Hero menggunakan gambar dari template yang dipilih. Format JPG, PNG, atau WebP, maksimal 3 MB.', 'If no preview image is uploaded, the Hero uses the selected template image. JPG, PNG, or WebP, max 3 MB.'],
    ['admin.addShowcaseTitle', 'Tambah CV Showcase', 'Add CV Showcase'],
    ['admin.showcaseTemplate', 'Template CV', 'CV Template'],
    ['admin.chooseTemplate', 'Pilih template', 'Choose a template'],
    ['admin.showcaseTitle', 'Judul CV Showcase', 'CV Showcase Title'],
    ['admin.showcaseImage', 'Gambar preview (JPG/PNG/WebP, maks 3 MB)', 'Preview image (JPG/PNG/WebP, max 3 MB)'],
    ['admin.showcaseSort', 'Urutan tampilan', 'Display Order'],
    ['admin.featuredCv', 'CV utama', 'Featured CV'],
    ['admin.no', 'Tidak', 'No'],
    ['admin.yes', 'Ya', 'Yes'],
    ['admin.shortDescription', 'Deskripsi singkat', 'Short Description'],
    ['admin.showcaseList', 'CV Showcase', 'CV Showcase'],
    ['admin.editShowcase', 'Edit Showcase', 'Edit Showcase'],
    ['admin.replaceShowcaseImage', 'Ganti gambar preview (opsional)', 'Replace preview image (optional)'],
    ['admin.deleteShowcase', 'Hapus Showcase', 'Delete Showcase'],
    ['admin.showcaseEmpty', 'Belum ada CV showcase. Tambahkan template untuk ditampilkan pada Hero halaman utama.', 'No CV showcases yet. Add a template to display in the homepage Hero.'],
    ['admin.showcaseSavedSettings', 'Pengaturan showcase berhasil disimpan.', 'Showcase settings saved successfully.'],
    ['admin.showcaseAdded', 'CV showcase berhasil ditambahkan.', 'CV showcase added successfully.'],
    ['admin.showcaseUpdated', 'CV showcase berhasil diperbarui.', 'CV showcase updated successfully.'],
    ['admin.showcaseDeleted', 'CV showcase berhasil dihapus.', 'CV showcase deleted successfully.'],
    ['admin.showcaseInvalidSettings', 'Pengaturan showcase tidak valid.', 'Invalid showcase settings.'],
    ['admin.showcaseFieldsInvalid', 'Isi template, judul, urutan, dan status dengan benar.', 'Enter a valid template, title, display order, and status.'],
    ['admin.showcaseTemplateMissing', 'Template yang dipilih tidak ditemukan.', 'The selected template was not found.'],
    ['admin.showcaseInvalid', 'Showcase tidak valid.', 'Invalid showcase.'],
    ['admin.showcaseMissing', 'Showcase tidak ditemukan.', 'Showcase not found.'],
    ['admin.deleteShowcaseConfirm', 'Hapus CV ini dari Hero Showcase? Template aslinya tidak akan dihapus.', 'Remove this CV from the Hero Showcase? The original template will not be deleted.'],
    ['admin.statusPaid', 'Lunas', 'Paid'],
    ['admin.deleteTemplateConfirm', 'Hapus template ini beserta halaman preview tambahannya? Pesanan lama tetap menyimpan harga transaksinya.', 'Delete this template and its extra preview pages? Existing orders will keep their original price.'],
    ['admin.previewPages', 'Halaman Preview CV', 'CV Preview Pages'],
    ['admin.previewPagesHelp', 'Tambahkan halaman CV tambahan untuk popup preview. Gambar utama template selalu ditampilkan pertama; halaman aktif diurutkan setelahnya.', 'Add extra CV pages for the preview popup. The main template image is always shown first; active extra pages follow in order.'],
    ['admin.extraPages', 'halaman tambahan', 'extra pages'],
    ['admin.uploadPreviewPage', 'Unggah halaman CV (JPG/PNG/WebP, maks 3 MB)', 'Upload CV page (JPG/PNG/WebP, max 3 MB)'],
    ['admin.extraPageOrder', 'Urutan halaman tambahan', 'Extra Page Order'],
    ['admin.addPreviewPage', 'Tambah Halaman Preview', 'Add Preview Page'],
    ['admin.extraPage', 'Halaman tambahan', 'Extra page'],
    ['admin.replaceImageOptional', 'Ganti gambar (opsional)', 'Replace image (optional)'],
    ['admin.pageOrder', 'Urutan halaman', 'Page Order'],
    ['admin.savePage', 'Simpan Halaman', 'Save Page'],
    ['admin.deletePage', 'Hapus Halaman', 'Delete Page'],
    ['admin.noExtraPages', 'Belum ada halaman tambahan.', 'No extra pages yet.'],
    ['admin.deletePreviewPageConfirm', 'Hapus halaman preview ini dari template?', 'Delete this preview page from the template?'],
    ['admin.pageTemplateOrderInvalid', 'Template dan urutan halaman harus valid.', 'Choose a valid template and page order.'],
    ['admin.templateNotFound', 'Template tidak ditemukan.', 'Template not found.'],
    ['admin.pageImageRequired', 'Pilih gambar halaman preview terlebih dahulu.', 'Choose a preview page image first.'],
    ['admin.pageAdded', 'Halaman preview berhasil ditambahkan.', 'Preview page added successfully.'],
    ['admin.pageDataInvalid', 'Data halaman preview tidak valid.', 'Invalid preview page data.'],
    ['admin.pageNotFound', 'Halaman preview tidak ditemukan.', 'Preview page not found.'],
    ['admin.pageUpdated', 'Halaman preview berhasil diperbarui.', 'Preview page updated successfully.'],
    ['admin.pageInvalid', 'Halaman preview tidak valid.', 'Invalid preview page.'],
    ['admin.priceSettingsTitle', 'Pengaturan Harga Layanan', 'Service Pricing Settings'],
    ['admin.service', 'Layanan', 'Service'],
    ['admin.serviceName', 'Nama layanan', 'Service Name'],
    ['admin.serviceDescription', 'Deskripsi', 'Description'],
    ['admin.serviceActive', 'Layanan aktif', 'Service is active'],
    ['admin.saveSettings', 'Simpan Pengaturan', 'Save Settings'],
    ['admin.pricesUpdated', 'Pengaturan harga diperbarui.', 'Pricing settings updated.'],
    ['admin.qrisSettings', 'Pengaturan Pembayaran QRIS', 'QRIS Payment Settings'],
    ['admin.qrisUploadInfo', 'Unggah QRIS resmi milik Anda. QRIS hanya ditampilkan pada halaman pembayaran ketika statusnya Aktif.', 'Upload your official QRIS. It will appear on the payment page only when enabled.'],
    ['admin.noQris', 'Belum ada gambar QRIS. Pembayaran QRIS belum tersedia untuk pelanggan.', 'No QRIS image yet. QRIS payment is not available to customers.'],
    ['admin.officialQris', 'Gambar QRIS resmi (JPG/PNG/WebP, maks. 5 MB)', 'Official QRIS image (JPG/PNG/WebP, max 5 MB)'],
    ['admin.merchant', 'Nama merchant (opsional)', 'Merchant name (optional)'],
    ['admin.paymentEnabled', 'Status pembayaran', 'Payment status'],
    ['admin.instructions', 'Instruksi pembayaran', 'Payment instructions'],
    ['admin.qrisSaved', 'Pengaturan pembayaran berhasil disimpan.', 'Payment settings saved successfully.'],
    ['admin.qrisDeleted', 'QRIS dihapus dan pembayaran QRIS dinonaktifkan.', 'QRIS removed and QRIS payments disabled.'],
    ['admin.qrisUploadFirst', 'Upload QRIS terlebih dahulu sebelum mengaktifkan pembayaran.', 'Upload a QRIS image before enabling payments.'],
    ['admin.qrisMissing', 'File QRIS tidak ditemukan. Silakan upload ulang.', 'QRIS file not found. Please upload it again.'],
    ['admin.deleteQris', 'Hapus QRIS', 'Remove QRIS'],
    ['admin.deleteQrisConfirm', 'Hapus QRIS dan nonaktifkan pembayaran?', 'Remove QRIS and disable payments?'],
    ['admin.verification', 'Verifikasi Pembayaran', 'Payment Verification'],
    ['admin.personalData', 'Data Pribadi', 'Personal Details'],
    ['admin.orderInformation', 'Informasi Pesanan', 'Order Information'],
    ['admin.birthDetails', 'TTL', 'Place and Date of Birth'],
    ['admin.templateLabel', 'Template:', 'Template:'],
    ['admin.languageLabel', 'Bahasa:', 'Language:'],
    ['admin.typeLabel', 'Jenis:', 'Type:'],
    ['admin.templatePriceLabel', 'Harga template:', 'Template price:'],
    ['admin.servicePriceLabel', 'Layanan tambahan:', 'Additional service:'],
    ['admin.discountLabel', 'Diskon:', 'Discount:'],
    ['admin.customerNote', 'Catatan pelanggan:', 'Customer note:'],
    ['admin.education', 'Pendidikan', 'Education'],
    ['admin.workExperience', 'Pengalaman Kerja', 'Work Experience'],
    ['admin.skills', 'Keahlian', 'Skills'],
    ['admin.hardSkillsLabel', 'Keahlian Teknis:', 'Hard Skills:'],
    ['admin.softSkillsLabel', 'Keahlian Interpersonal:', 'Soft Skills:'],
    ['admin.customerNoteLabel', 'Catatan pelanggan:', 'Customer note:'],
    ['admin.photoLabel', 'Foto:', 'Photo:'],
    ['admin.oldCvLabel', 'CV Lama:', 'Previous CV:'],
    ['admin.supportingLabel', 'Dokumen Pendukung:', 'Supporting Documents:'],
    ['admin.methodLabel', 'Metode:', 'Method:'],
    ['admin.certificates', 'Sertifikat:', 'Certificates:'],
    ['admin.customerDocuments', 'Dokumen Pelanggan', 'Customer Documents'],
    ['admin.photo', 'Foto', 'Photo'],
    ['admin.oldCv', 'CV Lama', 'Previous CV'],
    ['admin.supportingDocuments', 'Dokumen Pendukung', 'Supporting Documents'],
    ['admin.viewDownload', 'Unduh / Lihat', 'Download / View'],
    ['admin.downloadProof', 'Unduh bukti pembayaran', 'Download payment proof'],
    ['admin.proofPending', 'Belum ada bukti pembayaran.', 'No payment proof submitted.'],
    ['admin.paymentReported', 'Pembayaran dilaporkan', 'Payment reported'],
    ['admin.rejectionRequired', 'Catatan penolakan (wajib saat menolak)', 'Rejection note (required when rejecting)'],
    ['admin.approve', 'Setujui Pembayaran', 'Approve Payment'],
    ['admin.reject', 'Tolak', 'Reject'],
    ['admin.rejectionNote', 'Catatan penolakan:', 'Rejection note:'],
    ['admin.paymentUnavailable', 'Informasi pembayaran belum tersedia.', 'Payment information is not available.'],
    ['admin.editCustomer', 'Edit Data Pelanggan', 'Edit Customer Details'],
    ['admin.name', 'Nama', 'Name'],
    ['admin.address', 'Alamat', 'Address'],
    ['admin.saveData', 'Simpan Data', 'Save Details'],
    ['admin.editOrder', 'Edit Pesanan', 'Edit Order'],
    ['admin.adminNote', 'Catatan admin', 'Admin Note'],
    ['admin.saveStatus', 'Simpan Status', 'Save Status'],
    ['admin.uploadResult', 'Upload Hasil CV', 'Upload Completed CV'],
    ['admin.uploadPdf', 'Upload Hasil PDF', 'Upload PDF Result'],
    ['admin.uploadRevision', 'Upload Revisi', 'Upload Revision'],
    ['admin.filePdf', 'File PDF', 'PDF File'],
    ['admin.revisionNote', 'Catatan revisi', 'Revision Note'],
    ['admin.result', 'Hasil', 'Result'],
    ['admin.orderUpdated', 'Pesanan diperbarui.', 'Order updated.'],
    ['admin.paymentMustBePaid', 'Verifikasi pembayaran harus berstatus Paid sebelum pesanan diproses.', 'Payment must be verified as Paid before the order can be processed.'],
    ['admin.paymentNotWaiting', 'Pembayaran ini tidak sedang menunggu verifikasi.', 'This payment is not awaiting verification.'],
    ['admin.rejectionNoteRequired', 'Catatan penolakan wajib diisi.', 'A rejection note is required.'],
    ['admin.noProofApproval', 'Tidak dapat menyetujui pembayaran tanpa bukti yang diunggah.', 'Cannot approve payment without uploaded proof.'],
    ['admin.paymentChanged', 'Status pembayaran berubah. Muat ulang halaman.', 'Payment status changed. Reload the page.'],
    ['admin.paymentApproved', 'Pembayaran disetujui. Status pesanan menjadi Paid.', 'Payment approved. Order status is now Paid.'],
    ['admin.paymentRejected', 'Pembayaran ditolak; pelanggan dapat mengunggah bukti baru.', 'Payment rejected; the customer can upload new proof.'],
    ['admin.reviewInvalid', 'Aksi verifikasi tidak valid.', 'Invalid verification action.'],
    ['admin.customerUpdated', 'Data pelanggan diperbarui.', 'Customer details updated.'],
    ['admin.resultUploaded', 'Hasil CV berhasil diunggah.', 'CV result uploaded successfully.'],
    ['admin.revisionUploaded', 'Revisi berhasil diunggah.', 'Revision uploaded successfully.'],
    ['admin.loginWelcome', 'Selamat datang kembali.', 'Welcome back.'],
    ['admin.loginIntro', 'Masuk untuk mengelola studio CVORA.', 'Sign in to manage CVORA Studio.'],
    ['admin.username', 'Nama pengguna', 'Username'],
    ['admin.password', 'Kata sandi', 'Password'],
    ['admin.login', 'Masuk ke Dashboard', 'Sign In to Dashboard'],
    ['admin.loginError', 'Username atau password salah.', 'Incorrect username or password.'],
    ['system.databaseNotReady', 'Database belum siap. Jalankan database.sql terlebih dahulu.', 'The database is not ready. Run database.sql first.'],
    ['system.invalidRequest', 'Permintaan tidak valid.', 'Invalid request.'],
    ['system.uploadFailed', 'Gagal mengunggah file.', 'File upload failed.'],
    ['system.fileTooLarge', 'Ukuran file melebihi batas.', 'The file exceeds the size limit.'],
    ['system.fileType', 'Tipe file tidak diizinkan.', 'This file type is not allowed.'],
    ['system.fileFormat', 'Format file tidak didukung.', 'This file format is not supported.'],
    ['system.fileSave', 'File tidak dapat disimpan.', 'The file could not be saved.'],
    ['system.orderNotFound', 'Pesanan tidak ditemukan.', 'Order not found.'],
    ['system.formError', 'Terjadi kesalahan. Silakan coba kembali.', 'Something went wrong. Please try again.']
  ];

  const dictionaries = { id: {}, en: {} };
  const keyBySource = new Map();
  for (const [key, idText, enText] of entries) {
    dictionaries.id[key] = idText;
    dictionaries.en[key] = enText;
    keyBySource.set(idText, key);
    keyBySource.set(enText, key);
  }

  const adminPage = document.body.classList.contains('admin-body') || location.pathname.includes('/admin/');
  const storageKey = adminPage ? 'cvora-admin-language' : 'cvora-language';
  let language = 'id';
  try {
    const saved = localStorage.getItem(storageKey);
    if (saved === 'en' || saved === 'id') language = saved;
  } catch {
    language = 'id';
  }

  function mappedDynamicText(text) {
    const clean = text.trim().replace(/\s+/g, ' ');
    const orderStatusLabels = {
      'New Order': ['Pesanan Diterima', 'New Order'],
      Unpaid: ['Menunggu Pembayaran', 'Unpaid'],
      Paid: ['Lunas', 'Paid'],
      'Waiting Verification': ['Menunggu Verifikasi', 'Waiting Verification'],
      Rejected: ['Ditolak', 'Rejected'],
      Processing: ['Sedang Diproses', 'Processing'],
      Revision: ['Perlu Revisi', 'Revision'],
      Completed: ['Selesai', 'Completed']
    };
    if (orderStatusLabels[clean]) return orderStatusLabels[clean][language === 'en' ? 1 : 0];
    const discount = clean.match(/^(Diskon|Discount): (Rp\s+[\d.]+)$/);
    if (discount) return `${language === 'en' ? 'Discount' : 'Diskon'}: ${discount[2]}`;
    const orderHeading = clean.match(/^Pesanan (CV-[A-Z0-9-]+)$/);
    if (orderHeading) return language === 'en' ? `Order ${orderHeading[1]}` : clean;
    const adminGreeting = clean.match(/^Halo, (.+)$/);
    if (adminGreeting) return language === 'en' ? `Hello, ${adminGreeting[1]}` : clean;
    const serviceHeading = clean.match(/^Layanan (\d+)$/);
    if (serviceHeading) return language === 'en' ? `Service ${serviceHeading[1]}` : clean;
    const paymentMethod = clean.match(/^Metode: (.+)$/);
    if (paymentMethod) return language === 'en' ? `Method: ${paymentMethod[1]}` : clean;
    const serviceOption = clean.match(/^(CV Bahasa Indonesia|CV Bahasa Inggris)(\s+—\s+Rp\s+[\d.]+)$/);
    if (serviceOption) {
      const service = serviceOption[1] === 'CV Bahasa Indonesia'
        ? (language === 'en' ? 'CV in Indonesian' : 'CV Bahasa Indonesia')
        : (language === 'en' ? 'CV in English' : 'CV Bahasa Inggris');
      return `${service}${serviceOption[2]}`;
    }
    const templateOption = clean.match(/^(.+?) — (Professional|Modern|ATS Friendly|Creative) — (Rp\s+[\d.]+)$/);
    if (templateOption) {
      const categories = {
        Professional: language === 'en' ? 'Professional' : 'Profesional',
        Modern: language === 'en' ? 'Modern' : 'Modern',
        'ATS Friendly': language === 'en' ? 'ATS Friendly' : 'Ramah ATS',
        Creative: language === 'en' ? 'Creative' : 'Kreatif'
      };
      return `${templateOption[1]} — ${categories[templateOption[2]]} — ${templateOption[3]}`;
    }
    const templateDescription = clean.match(/^Template (.+) untuk tampilan CV yang profesional\.$/);
    if (templateDescription) {
      return language === 'en'
        ? `The ${templateDescription[1]} template offers a polished, professional CV design.`
        : clean;
    }
    const orderInformation = clean.match(/^Template: (.+) \| (Bahasa|Language): (.+) \| (Jenis|Type): (.+)$/);
    if (orderInformation) {
      const cvLanguage = orderInformation[3] === 'Inggris' || orderInformation[3] === 'English'
        ? (language === 'en' ? 'English' : 'Inggris')
        : (language === 'en' ? 'Indonesian' : 'Indonesia');
      const cvType = orderInformation[5] === 'CV Bahasa Inggris' || orderInformation[5] === 'CV in English'
        ? (language === 'en' ? 'CV in English' : 'CV Bahasa Inggris')
        : (language === 'en' ? 'CV in Indonesian' : 'CV Bahasa Indonesia');
      return language === 'en'
        ? `Template: ${orderInformation[1]} | Language: ${cvLanguage} | Type: ${cvType}`
        : `Template: ${orderInformation[1]} | Bahasa: ${cvLanguage} | Jenis: ${cvType}`;
    }
    const orderPrices = clean.match(/^(Harga template|Template price): (Rp\s+[\d.]+) \| (Layanan tambahan|Additional service): (Rp\s+[\d.]+) \| (Diskon|Discount): (Rp\s+[\d.]+)$/);
    if (orderPrices) {
      return language === 'en'
        ? `Template price: ${orderPrices[2]} | Additional service: ${orderPrices[4]} | Discount: ${orderPrices[6]}`
        : `Harga template: ${orderPrices[2]} | Layanan tambahan: ${orderPrices[4]} | Diskon: ${orderPrices[6]}`;
    }
    const customerNote = clean.match(/^(Catatan pelanggan|Customer note): (.*)$/);
    if (customerNote) {
      return language === 'en' ? `Customer note: ${customerNote[2]}` : `Catatan pelanggan: ${customerNote[2]}`;
    }
    return null;
  }

  function translateTextNode(node) {
    if (!node.nodeValue || !node.parentElement) return;
    if (node.parentElement.closest('textarea')) return;
    const current = node.nodeValue;
    const clean = (node.__cvoraDynamicText || current).trim().replace(/\s+/g, ' ');
    const required = /\*$/.test(clean);
    const phrase = required ? clean.replace(/\s*\*$/, '') : clean;
    let key = node.__cvoraI18nKey || keyBySource.get(phrase);
    if (key) {
      node.__cvoraI18nKey = key;
      node.parentElement.setAttribute('data-i18n', key);
      const before = current.match(/^\s*/)?.[0] || '';
      const after = current.match(/\s*$/)?.[0] || '';
      node.nodeValue = `${before}${dictionaries[language][key]}${required ? ' *' : ''}${after}`;
      return;
    }
    const dynamic = mappedDynamicText(clean);
    if (dynamic !== null) {
      node.__cvoraDynamicText = clean;
      node.nodeValue = `${current.match(/^\s*/)?.[0] || ''}${dynamic}${current.match(/\s*$/)?.[0] || ''}`;
    }
  }

  const translatedAttributes = ['placeholder', 'aria-label', 'title', 'alt', 'content'];
  function translateAttributes(element) {
    for (const attribute of translatedAttributes) {
      if (!element.hasAttribute(attribute)) continue;
      const value = element.getAttribute(attribute);
      const key = element.dataset[`cvora${attribute.replace(/-([a-z])/g, (_, c) => c.toUpperCase()).replace(/^./, c => c.toUpperCase())}`]
        || keyBySource.get(value.trim());
      const datasetKey = `cvora${attribute.replace(/-([a-z])/g, (_, c) => c.toUpperCase()).replace(/^./, c => c.toUpperCase())}`;
      if (!key) {
        const dynamicKey = `cvoraDynamic${datasetKey.slice(5)}`;
        const source = element.dataset[dynamicKey] || value;
        const preview = source.match(/^(.+) CV preview$/);
        const choose = source.match(/^Choose (.+)$/);
        const qris = source.match(/^QRIS resmi (.+)$/);
        let dynamicText = null;
        if (attribute === 'alt' && preview) {
          dynamicText = language === 'en' ? `${preview[1]} CV preview` : `Pratinjau CV ${preview[1]}`;
        } else if (attribute === 'aria-label' && choose) {
          dynamicText = language === 'en' ? `Choose ${choose[1]}` : `Pilih ${choose[1]}`;
        } else if (attribute === 'alt' && qris) {
          dynamicText = language === 'en' ? `Official QRIS for ${qris[1]}` : `QRIS resmi ${qris[1]}`;
        }
        if (dynamicText !== null) {
          element.dataset[dynamicKey] = source;
          element.setAttribute(attribute, dynamicText);
        }
        continue;
      }
      element.dataset[datasetKey] = key;
      element.setAttribute(`data-i18n-${attribute}`, key);
      element.setAttribute(attribute, dictionaries[language][key]);
    }
  }

  function translateTree(root) {
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    let node;
    while ((node = walker.nextNode())) translateTextNode(node);
    if (root.nodeType === Node.ELEMENT_NODE) {
      translateAttributes(root);
      root.querySelectorAll('*').forEach(translateAttributes);
    }
  }

  function translateStoredTextareaValues() {
    document.querySelectorAll('textarea[name^="service["]').forEach(field => {
      if (!field.__cvoraTextareaKey) {
        const key = keyBySource.get(field.value.trim());
        if (!['home.serviceIndonesiaDesc', 'home.serviceEnglishDesc', 'home.serviceAtsDesc'].includes(key)) return;
        field.__cvoraTextareaKey = key;
        field.__cvoraTextareaSource = field.value;
        field.addEventListener('input', () => {
          field.__cvoraTextareaEdited = true;
        });
      }
      if (!field.__cvoraTextareaEdited) {
        field.value = dictionaries[language][field.__cvoraTextareaKey];
      }
    });
    document.querySelectorAll('input[name^="service["][name$="[name]"]').forEach(field => {
      if (!field.__cvoraServiceNameKey) {
        const key = keyBySource.get(field.value.trim());
        if (key !== 'home.serviceIndonesia' && key !== 'home.serviceEnglish') return;
        field.__cvoraServiceNameKey = key;
        field.__cvoraServiceNameSource = field.value;
        field.addEventListener('input', () => {
          field.__cvoraServiceNameEdited = true;
        });
      }
      if (!field.__cvoraServiceNameEdited) {
        field.value = dictionaries[language][field.__cvoraServiceNameKey];
      }
    });
  }

  function updateTitle() {
    const title = document.title;
    const paymentTitle = title.match(/^(Payment|Pembayaran) (.+) — CVORA$/);
    if (paymentTitle) {
      document.title = language === 'en'
        ? `Payment ${paymentTitle[2]} — CVORA`
        : `Pembayaran ${paymentTitle[2]} — CVORA`;
      return;
    }
    const key = keyBySource.get(title);
    if (key) document.title = dictionaries[language][key];
  }

  function insertSwitcher() {
    const host = adminPage
      ? document.querySelector('.admin-top') || document.querySelector('.login-card')
      : document.querySelector('.nav-inner') || document.querySelector('.order-wrap');
    if (!host || host.querySelector('.language-switcher')) return;
    const switcher = document.createElement('div');
    switcher.className = `language-switcher${host.classList.contains('login-card') ? ' language-switcher-login' : ''}`;
    switcher.setAttribute('role', 'group');
    switcher.setAttribute('aria-label', language === 'id' ? 'Pilih bahasa' : 'Choose language');
    for (const [code, label] of [['id', '🇮🇩 ID'], ['en', '🇬🇧 EN']]) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'language-option';
      button.dataset.language = code;
      button.textContent = label;
      button.setAttribute('aria-pressed', String(language === code));
      button.addEventListener('click', () => setLanguage(code));
      switcher.appendChild(button);
    }
    if (host.classList.contains('login-card')) host.insertBefore(switcher, host.querySelector('h1'));
    else host.appendChild(switcher);
  }

  function setLanguage(nextLanguage) {
    if (nextLanguage !== 'id' && nextLanguage !== 'en') return;
    language = nextLanguage;
    document.documentElement.lang = language;
    document.body.dataset.language = language;
    document.querySelectorAll('input, select, textarea').forEach(field => field.setCustomValidity(''));
    translateTree(document.body);
    translateStoredTextareaValues();
    updateTitle();
    const switcher = document.querySelector('.language-switcher');
    if (switcher) {
      switcher.setAttribute('aria-label', language === 'id' ? 'Pilih bahasa' : 'Choose language');
      switcher.querySelectorAll('[data-language]').forEach(button => {
        button.setAttribute('aria-pressed', String(button.dataset.language === language));
      });
    }
    try {
      localStorage.setItem(storageKey, language);
    } catch {
      return;
    }
  }

  document.addEventListener('invalid', event => {
    const field = event.target;
    if (!(field instanceof HTMLInputElement || field instanceof HTMLSelectElement || field instanceof HTMLTextAreaElement)) return;
    if (field.validity.valueMissing) {
      field.setCustomValidity(language === 'id' ? 'Harap isi bidang ini.' : 'Please fill out this field.');
    } else if (field.validity.typeMismatch) {
      const message = field.type === 'email'
        ? (language === 'id' ? 'Masukkan alamat email yang valid.' : 'Please enter a valid email address.')
        : (language === 'id' ? 'Masukkan alamat yang valid.' : 'Please enter a valid address.');
      field.setCustomValidity(message);
    } else if (field.validity.badInput) {
      field.setCustomValidity(language === 'id' ? 'Masukkan nilai yang valid.' : 'Please enter a valid value.');
    } else if (field.validity.tooLong || field.validity.tooShort) {
      field.setCustomValidity(language === 'id' ? 'Panjang teks tidak valid.' : 'The text length is not valid.');
    } else if (field.validity.rangeUnderflow || field.validity.rangeOverflow) {
      field.setCustomValidity(language === 'id' ? 'Nilai berada di luar batas yang diizinkan.' : 'The value is outside the allowed range.');
    } else if (field.validity.stepMismatch) {
      field.setCustomValidity(language === 'id' ? 'Masukkan nilai dengan interval yang sesuai.' : 'Please enter a value that matches the required interval.');
    } else if (!field.validity.valid) {
      field.setCustomValidity(language === 'id' ? 'Periksa kembali nilai yang dimasukkan.' : 'Please check the value you entered.');
    }
  }, true);
  document.addEventListener('input', event => {
    if (event.target instanceof HTMLInputElement || event.target instanceof HTMLSelectElement || event.target instanceof HTMLTextAreaElement) {
      event.target.setCustomValidity('');
    }
  }, true);
  document.addEventListener('submit', event => {
    const form = event.target instanceof HTMLFormElement ? event.target : null;
    document.querySelectorAll('textarea[name^="service["], input[name^="service["][name$="[name]"]').forEach(field => {
      if (field.__cvoraTextareaSource && !field.__cvoraTextareaEdited) {
        field.value = field.__cvoraTextareaSource;
      }
      if (field.__cvoraServiceNameSource && !field.__cvoraServiceNameEdited) {
        field.value = field.__cvoraServiceNameSource;
      }
    });
    if (form?.hasAttribute('data-i18n-export')) {
      const languageField = form.elements.namedItem('interface_language');
      if (languageField instanceof HTMLInputElement) languageField.value = language;
    }
    const key = form?.dataset.confirmI18n || '';
    if (key && dictionaries[language][key] && !window.confirm(dictionaries[language][key])) {
      event.preventDefault();
    }
  });

  translateTree(document.body);
  translateStoredTextareaValues();
  insertSwitcher();
  document.documentElement.lang = language;
  document.body.dataset.language = language;
  updateTitle();
  const observer = new MutationObserver(records => {
    for (const record of records) {
      for (const addedNode of record.addedNodes) {
        if (addedNode.nodeType === Node.TEXT_NODE) translateTextNode(addedNode);
        else if (addedNode.nodeType === Node.ELEMENT_NODE) {
          translateTree(addedNode);
          translateStoredTextareaValues();
        }
      }
    }
  });
  observer.observe(document.body, { childList: true, subtree: true });
})();
