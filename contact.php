<?php
// contact.php - LUMINA
// Contact page with database save and PHPMailer
$page_title = 'Contact | LUMINA';
require_once 'includes/header.php';

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($full_name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Save to database
        if (saveContactMessage($full_name, $email, $subject, $message)) {
            
            // Send email using PHPMailer
            $mail = new PHPMailer(true);
            
            try {
                // SMTP Configuration
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'msajjadjan31@gmail.com';      // 🔴 Apna Gmail
                $mail->Password   = 'khanlala@@0315&&_khan';        // 🔴 App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                
                // Recipients
                $mail->setFrom('amzeenllc@gmail.com', 'LUMINA Contact');
                $mail->addAddress('msajjadjan31@gmail.com', 'Sajjad Jan');  // ✅ Email yahan bhejega
                $mail->addReplyTo($email, $full_name);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = 'New Contact Message: ' . ($subject ?: 'No Subject');
                
                // Email Body
                $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
                        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                        .header { background: #00dbe9; color: #00363a; padding: 20px; border-radius: 10px 10px 0 0; text-align: center; }
                        .content { padding: 20px; }
                        .field { margin-bottom: 15px; }
                        .label { font-weight: bold; color: #333; }
                        .value { color: #555; margin-top: 5px; padding: 8px 12px; background: #f9f9f9; border-radius: 5px; }
                        .footer { text-align: center; padding: 20px; color: #888; font-size: 12px; border-top: 1px solid #eee; margin-top: 20px; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>📩 New Contact Message</h2>
                            <p style='margin:0;'>From: {$full_name}</p>
                        </div>
                        <div class='content'>
                            <div class='field'>
                                <div class='label'>👤 Name:</div>
                                <div class='value'>{$full_name}</div>
                            </div>
                            <div class='field'>
                                <div class='label'>📧 Email:</div>
                                <div class='value'>{$email}</div>
                            </div>
                            " . ($subject ? "
                            <div class='field'>
                                <div class='label'>📝 Subject:</div>
                                <div class='value'>{$subject}</div>
                            </div>
                            " : "") . "
                            <div class='field'>
                                <div class='label'>💬 Message:</div>
                                <div class='value' style='white-space: pre-wrap;'>{$message}</div>
                            </div>
                        </div>
                        <div class='footer'>
                            <p>This message was sent from LUMINA Contact Form</p>
                            <p>IP: {$_SERVER['REMOTE_ADDR']} | Date: " . date('Y-m-d H:i:s') . "</p>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
                $mail->AltBody = "New Contact Message\n\nName: {$full_name}\nEmail: {$email}\nSubject: {$subject}\nMessage: {$message}";
                
                $mail->send();
                $success = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
                
            } catch (Exception $e) {
                $error = 'Message could not be sent. Please try again later.';
                error_log("Mail Error: " . $mail->ErrorInfo);
            }
            
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>

<main class="pt-32 pb-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">

    <!-- Hero Section -->
    <section class="mb-20 text-center md:text-left fade-in-up">
        <div class="inline-flex items-center px-4 py-1.5 glass-panel rounded-full mb-6 border-primary/20">
            <span class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mr-3"></span>
            <span class="font-label-caps text-label-caps text-primary uppercase">Status: Online</span>
        </div>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-primary mb-6 tracking-tight">
            Connect with <span class="text-primary-fixed-dim">the Future</span>
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
            Our specialized teams are ready to assist with your technical inquiries, collection acquisitions, or media partnerships. Reach out and experience the next era of service.
        </p>
    </section>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-bento-gap">

        <!-- Contact Form -->
        <div class="lg:col-span-7 glass-panel rounded-xl p-8 md:p-12 order-2 lg:order-1 fade-in-up">
            <h3 class="font-headline-md text-headline-md text-primary mb-8">Send a Transmission</h3>
            
            <?php if ($success): ?>
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-6 text-sm flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">error</span>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <form class="space-y-10" method="POST" action="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="floating-label-group">
                        <input id="name" name="name" placeholder=" " required type="text" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        <label for="name">Full Name</label>
                    </div>
                    <div class="floating-label-group">
                        <input id="email" name="email" placeholder=" " required type="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        <label for="email">Email Address</label>
                    </div>
                </div>
                <div class="floating-label-group">
                    <input id="subject" name="subject" placeholder=" " type="text" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    <label for="subject">Subject</label>
                </div>
                <div class="floating-label-group">
                    <textarea id="message" name="message" placeholder=" " required rows="4"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    <label for="message">Your Message</label>
                </div>
                <button class="w-full md:w-auto px-10 py-4 bg-primary text-on-primary font-semibold rounded-lg glow-btn flex items-center justify-center gap-2 group" type="submit">
                    Initiate Contact
                    <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">send</span>
                </button>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-5 flex flex-col gap-bento-gap order-1 lg:order-2 fade-in-up">

            <div class="glass-panel rounded-xl p-6 flex items-start gap-4">
                <div class="bg-primary/10 p-3 rounded-lg">
                    <span class="material-symbols-outlined text-primary">location_on</span>
                </div>
                <div>
                    <h4 class="font-headline-sm text-headline-sm text-primary mb-2">Global Headquarters</h4>
                    <p class="text-on-surface-variant">Neo-Center Plaza, Suite 402<br>Zurich Tech District, 8001<br>Switzerland</p>
                </div>
            </div>

            <div class="glass-panel rounded-xl p-6 flex items-start gap-4">
                <div class="bg-secondary/10 p-3 rounded-lg">
                    <span class="material-symbols-outlined text-secondary">terminal</span>
                </div>
                <div class="w-full">
                    <div class="flex justify-between items-start">
                        <h4 class="font-headline-sm text-headline-sm text-primary mb-2">Technical Support</h4>
                        <span class="text-xs font-label-caps text-secondary uppercase border border-secondary/20 px-2 py-1 rounded">24/7 Priority</span>
                    </div>
                    <p class="text-on-surface-variant mb-4">Direct assistance for Lumina hardware and digital core troubleshooting.</p>
                    <a class="text-primary font-medium hover:underline flex items-center gap-1" href="mailto:support@lumina.tech">
                        support@lumina.tech
                        <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </a>
                </div>
            </div>

            <div class="glass-panel rounded-xl p-6 flex items-start gap-4">
                <div class="bg-tertiary/10 p-3 rounded-lg">
                    <span class="material-symbols-outlined text-tertiary">broadcast_on_home</span>
                </div>
                <div>
                    <h4 class="font-headline-sm text-headline-sm text-primary mb-2">Media Inquiries</h4>
                    <p class="text-on-surface-variant mb-4">Press kits, partnership proposals, and global exhibition requests.</p>
                    <a class="text-primary font-medium hover:underline flex items-center gap-1" href="mailto:media@lumina.tech">
                        media@lumina.tech
                        <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Map Block -->
        <div class="lg:col-span-12 h-96 rounded-xl relative overflow-hidden glass-panel order-3 mt-4 fade-in-up">
            <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest/80 to-transparent z-10 pointer-events-none"></div>
            <div class="absolute top-6 left-6 z-20 flex flex-col gap-2">
                <div class="glass-panel px-4 py-2 rounded-lg border-primary/20 backdrop-blur-md">
                    <p class="font-label-caps text-xs text-primary uppercase tracking-widest">Interactive Geolocation</p>
                    <p class="text-headline-sm text-white">47.3769° N, 8.5417° E</p>
                </div>
            </div>
            <div class="absolute bottom-6 right-6 z-20">
                <button class="bg-white/10 hover:bg-white/20 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/10 transition-all active:scale-95 flex items-center gap-2">
                    <span class="material-symbols-outlined">zoom_in</span>
                    Explore Hub
                </button>
            </div>
            <div class="w-full h-full grayscale contrast-125 brightness-50" 
                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAdoZBwfdVrVF_Bm-yIT_fFSUdJBPJJYWiTm_fHIALnmYYpLYB77L6tv1PZmsX82ArZoPIrDHoZiyzMIFxtbBDssp5_5pNxpgO_M8-TwzgUxmsW6a7D5vwqvmAnRgMep-CbKUoxd4GxSvFCHPtDXFushZqGymewGTMZhMYy0qa89ccEEiw5PdsMs3iAynoRA0t2-xULvLrGF_Ti83JSil8SlGAH-SDx195gXCRhWTz4Raa4AeRSegrMLND2eO49cu5mG9QUeQOESrM')">
            </div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 pointer-events-none">
                <div class="absolute inset-0 rounded-full bg-primary/20 animate-ping" style="animation-duration: 2.5s;"></div>
                <div class="absolute inset-0 rounded-full bg-primary/40 animate-pulse" style="animation-duration: 2s;"></div>
                <div class="absolute inset-8 rounded-full bg-primary border-2 border-white shadow-[0_0_20px_#00dbe9]"></div>
            </div>
        </div>

    </div>

    <!-- Social Connections -->
    <section class="mt-20 flex flex-wrap justify-center gap-4 fade-in-up">
        <a href="#" class="px-8 py-4 glass-panel rounded-lg flex items-center gap-3 text-on-surface-variant hover:text-primary transition-all">
            <span class="material-symbols-outlined">alternate_email</span> Twitter
        </a>
        <a href="#" class="px-8 py-4 glass-panel rounded-lg flex items-center gap-3 text-on-surface-variant hover:text-primary transition-all">
            <span class="material-symbols-outlined">camera</span> Instagram
        </a>
        <a href="#" class="px-8 py-4 glass-panel rounded-lg flex items-center gap-3 text-on-surface-variant hover:text-primary transition-all">
            <span class="material-symbols-outlined">hub</span> LinkedIn
        </a>
        <a href="#" class="px-8 py-4 glass-panel rounded-lg flex items-center gap-3 text-on-surface-variant hover:text-primary transition-all">
            <span class="material-symbols-outlined">play_circle</span> YouTube
        </a>
    </section>

</main>

<!-- Footer -->
<footer class="bg-surface dark:bg-surface border-t border-white/10 w-full mt-12">
    <div class="flex flex-col md:flex-row justify-between items-center px-margin-desktop py-12 gap-bento-gap w-full max-w-container-max mx-auto">
        <div class="font-display-lg text-display-lg text-primary md:text-headline-md font-headline-md tracking-tighter">LUMINA</div>
        <div class="flex flex-wrap justify-center gap-6 font-label-caps text-label-caps">
            <a href="shop.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">Shop</a>
            <a href="about.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">About</a>
            <a href="cart.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">Cart</a>
            <a href="contact.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">Contact</a>
        </div>
        <div class="font-label-caps text-label-caps text-on-surface-variant/50 text-center md:text-right">
            © 2024 LUMINA Digital Craftsmanship. All rights reserved.
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var inputs = document.querySelectorAll('.floating-label-group input, .floating-label-group textarea');
        inputs.forEach(function(input) {
            if (input.value.length > 0) {
                input.setAttribute('placeholder', ' ');
            }
        });
    });
</script>

</body>
</html>