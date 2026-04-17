

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --puja-purple: #6a1b9a;
        --puja-purple-light: #f3e5f5;
        --puja-gold: #ffc107;
        --puja-text-dark: #2c2638;
        --puja-text-muted: #6b7280;
        --puja-border: rgba(106, 27, 154, 0.1);
    }

    .puja-detail-wrapper {
        background-color: #fcfaff;
        padding: 40px 0 80px;
        min-height: 100vh;
    }

    /* Hero Section Layout */
    .puja-hero-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        background: #fff;
        border-radius: 32px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(106, 27, 154, 0.05);
        margin-bottom: 40px;
        border: 1px solid var(--puja-border);
    }

    /* Gallery Styles */
    .puja-gallery-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .puja-main-img-wrapper {
        width: 100%;
        height: 50%;
        border-radius: 20px;
        overflow: hidden;
        aspect-ratio: 4/3;
       
    }

    .puja-main-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.5s ease;
    }

    .puja-main-img-wrapper:hover img {
        transform: scale(1.05);
    }

    .puja-thumb-strip {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .puja-thumb {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .puja-thumb.active {
        border-color: var(--puja-purple);
        box-shadow: 0 4px 12px rgba(106, 27, 154, 0.2);
    }

    /* Info Styles */
    .puja-info-panel {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .puja-category-tag {
        background: var(--puja-purple-light);
        color: var(--puja-purple);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 0.85rem;
        font-weight: 700;
        width: fit-content;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .puja-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--puja-text-dark);
        line-height: 1.2;
        margin: 0;
    }

    .puja-meta-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .puja-meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--puja-text-muted);
        font-size: 1rem;
    }

    .puja-meta-item i {
        color: var(--puja-purple);
        width: 20px;
        text-align: center;
    }

    .puja-ratings {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
    }

    .puja-stars {
        color: var(--puja-gold);
    }

    .read-reviews {
        color: #3b82f6;
        text-decoration: underline;
        font-weight: 500;
    }

    /* Countdown Timer Styling */
    .timer-section {
        background: linear-gradient(135deg, #ffffff 0%, #f9f7ff 100%);
        border: 1px solid var(--puja-border);
        border-radius: 20px;
        padding: 20px;
        margin: 10px 0;
    }

    .timer-label {
        font-size: 0.9rem;
        color: var(--puja-text-muted);
        margin-bottom: 12px;
        font-weight: 600;
    }

    .timer-display {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .timer-unit {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .timer-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--puja-text-dark);
        font-family: 'Courier New', Courier, monospace;
        background: #fff;
        padding: 5px 10px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        min-width: 45px;
        text-align: center;
    }

    .timer-sep {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--puja-purple);
        margin-bottom: 20px;
    }

    .timer-name {
        font-size: 0.75rem;
        color: var(--puja-text-muted);
        text-transform: uppercase;
        margin-top: 5px;
        font-weight: 700;
    }

    /* Action Buttons */
    .action-group {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 10px;
    }

    .btn-participate {
        background: var(--puja-purple);
        color: #fff !important;
        padding: 16px 32px;
        border-radius: 16px;
        font-size: 1.1rem;
        font-weight: 700;
        text-align: center;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(106, 27, 154, 0.2);
    }

    .btn-participate:hover {
        background: #511370;
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(106, 27, 154, 0.3);
    }

    .share-link {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--puja-text-muted);
        font-weight: 600;
        justify-content: flex-end;
    }

    .share-link i {
        color: #25d366;
        font-size: 1.2rem;
    }

    /* Description Card */
    .description-container {
        background: #fff;
        border-radius: 24px;
        padding: 40px;
        border: 1px solid var(--puja-border);
    }

    .desc-header {
        font-size: 1.35rem;
        font-weight: 800;
        color: #d81b60;
        margin-bottom: 20px;
    }

    .desc-text {
        color: #4b5563;
        line-height: 1.8;
        font-size: 1.05rem;
        margin-bottom: 30px;
    }

    .benefits-grid {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #4b5563;
        font-weight: 500;
    }

    .benefit-item i {
        color: #d81b60;
        background: #fdf2f8;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
    }

    .social-proof {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
    }

    .avatar-stack {
        display: flex;
    }

    .avatar-stack img {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 2px solid #fff;
        margin-left: -8px;
    }

    .avatar-stack img:first-child {
        margin-left: 0;
    }

    .proof-text {
        font-size: 0.9rem;
        color: var(--puja-text-muted);
    }

    .proof-text strong {
        color: #d81b60;
    }

    @media (max-width: 991.98px) {
        .puja-hero-grid {
            grid-template-columns: 1fr;
            padding: 24px;
        }
        .puja-title {
            font-size: 1.8rem;
        }
    }
</style>

<main class="puja-detail-wrapper">
    <div class="container">
        <!-- Hero Section -->
        <div class="puja-hero-grid">
            <!-- Left: Gallery -->
            <div class="puja-gallery-container">
                <?php
                    $image = $groupPuja->puja_image;
                    $imageUrl = $image ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image)) : asset('build/assets/images/person.png');
                    $startTime = $groupPuja->puja_start_time ? \Carbon\Carbon::parse($groupPuja->puja_start_time) : null;
                    $benefits = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", (string) ($groupPuja->puja_benefits ?? '')))));
                ?>

                <div class="puja-main-img-wrapper">
                    <img id="mainPujaImage" src="<?php echo e($imageUrl); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($groupPuja->puja_name); ?>">
                </div>
                
                <div class="puja-thumb-strip">
                    <img class="puja-thumb active" src="<?php echo e($imageUrl); ?>" onclick="changeImage(this.src, this)">
                    <?php if(!empty($groupPuja->extra_images)): ?>
                        <?php $__currentLoopData = $groupPuja->extra_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $extraImg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $extraUrl = \Illuminate\Support\Str::startsWith($extraImg, ['http://', 'https://']) ? $extraImg : asset($extraImg);
                            ?>
                            <img class="puja-thumb" src="<?php echo e($extraUrl); ?>" onclick="changeImage(this.src, this)">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Info -->
            <div class="puja-info-panel">
                <span class="puja-category-tag"><?php echo e($groupPuja->category->name ?? 'Group Puja'); ?></span>
                <h1 class="puja-title"><?php echo e($groupPuja->puja_name); ?></h1>

                <div class="puja-meta-list">
                    <div class="puja-meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo e($groupPuja->place ?? 'Online'); ?></span>
                    </div>
                    <div class="puja-meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span><?php echo e($startTime ? $startTime->format('h:i A, D, d M') : '--'); ?> | 2 hours Puja</span>
                    </div>
                </div>

                <div class="puja-ratings">
                    <div class="puja-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span>5 Stars</span>
                    <a href="#" class="read-reviews">Read Reviews</a>
                </div>

                <!-- Countdown Timer -->
                <?php if($startTime && $startTime->isFuture()): ?>
                <div class="timer-section">
                    <div class="timer-label">Puja starts in</div>
                    <div class="timer-display" id="pujaTimer" data-start="<?php echo e($startTime->toIso8601String()); ?>">
                        <div class="timer-unit">
                            <span class="timer-value" id="days">00</span>
                            <span class="timer-name">Day</span>
                        </div>
                        <span class="timer-sep">:</span>
                        <div class="timer-unit">
                            <span class="timer-value" id="hours">00</span>
                            <span class="timer-name">Hrs</span>
                        </div>
                        <span class="timer-sep">:</span>
                        <div class="timer-unit">
                            <span class="timer-value" id="minutes">00</span>
                            <span class="timer-name">Min</span>
                        </div>
                        <span class="timer-sep">:</span>
                        <div class="timer-unit">
                            <span class="timer-value" id="seconds">00</span>
                            <span class="timer-name">Sec</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="social-proof">
                    <div class="avatar-stack">
                        <img src="https://i.pravatar.cc/100?u=12" alt="user">
                        <img src="https://i.pravatar.cc/100?u=24" alt="user">
                        <img src="https://i.pravatar.cc/100?u=36" alt="user">
                    </div>
                    <div class="proof-text">
                        <strong>1,248+</strong> Devotees already booked this Puja
                    </div>
                </div>

                <div class="action-group">
                    <a href="<?php echo e(route('front.groupPujacheckout', ['slug' => $groupPuja->slug, 'id' => $groupPuja->id])); ?>" class="btn-participate">
                        Participate Now
                    </a>
                    <a href="<?php echo e(route('front.groupPujaChadhava', $groupPuja->slug)); ?>" class="btn btn-outline-secondary py-3" style="border-radius: 16px; font-weight: 700;">
                        Book Offerings (Chadhava) Separately
                    </a>
                    <a href="#" class="share-link">
                         Share <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Description Section -->
        <div class="description-container">
            <h2 class="desc-header">For stability, prosperity, and karmic purification in life</h2>
            <div class="desc-text">
                <?php echo nl2br(e($groupPuja->puja_description ?? '')); ?>

            </div>

            <?php if(!empty($benefits)): ?>
                <div class="benefits-grid">
                    <?php $__currentLoopData = $benefits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="benefit-item">
                            <i class="fas fa-check"></i>
                            <span><?php echo e($benefit); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="social-proof">
                <div class="avatar-stack">
                    <img src="https://i.pravatar.cc/100?u=12" alt="user">
                    <img src="https://i.pravatar.cc/100?u=24" alt="user">
                    <img src="https://i.pravatar.cc/100?u=36" alt="user">
                </div>
                <div class="proof-text">
                    <strong>1,248+</strong> Devotees already booked this Puja
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function changeImage(src, element) {
        document.getElementById('mainPujaImage').src = src;
        document.querySelectorAll('.puja-thumb').forEach(thumb => thumb.classList.remove('active'));
        element.classList.add('active');
    }

    // Countdown Timer Logic
    const timerElement = document.getElementById('pujaTimer');
    if (timerElement) {
        const startTimeStr = timerElement.getAttribute('data-start');
        const startTime = new Date(startTimeStr).getTime();

        const updateTimer = () => {
            const now = new Date().getTime();
            const distance = startTime - now;

            if (distance < 0) {
                clearInterval(timerInterval);
                timerElement.innerHTML = "<div class='timer-label text-success'>Puja has started!</div>";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').innerText = String(days).padStart(2, '0');
            document.getElementById('hours').innerText = String(hours).padStart(2, '0');
            document.getElementById('minutes').innerText = String(minutes).padStart(2, '0');
            document.getElementById('seconds').innerText = String(seconds).padStart(2, '0');
        };

        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer();
    }
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/group-puja-details.blade.php ENDPATH**/ ?>