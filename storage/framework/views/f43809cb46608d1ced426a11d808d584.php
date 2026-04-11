<?php $__env->startSection('content'); ?>
<?php
$todayActive = !request()->has('panchangDate');
$tomorrowActive = request('panchangDate') === date('Y-m-d', strtotime('+1 day'));
?>
<style>
    /* ── Panchang Page Redesign ── */
    :root {
        --theme-purple:#2a1c40;
        --theme-purple-dark: #2a1c40;
        --theme-purple-light: #f3f0ff;
        --border-color: #eaeaea;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
    }

    /* Breadcrumbs */
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbtext, .ib-km-breadcrumb .fa-home, .ib-km-breadcrumb a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }

    /* Page Heading */
    .ib-page-heading { font-size: 28px; font-weight: 800; color: var(--text-dark); margin-bottom: 15px; text-align: center; }
    .ib-page-heading span { color: var(--theme-purple); font-size: 20px; vertical-align: middle; margin-left: 8px; }
    .ib-page-desc { font-size: 15px; color: var(--text-muted); line-height: 1.6; text-align: center; max-width: 800px; margin: 0 auto; }

    /* Calendar Controls */
    .ib-calendar-controls { display: flex; justify-content: center; gap: 12px; margin: 30px 0; flex-wrap: wrap; }
    .ib-btn-outline {
        border: 2px solid var(--theme-purple); background: #fff; color: var(--theme-purple) !important;
        padding: 10px 25px; border-radius: 50px; font-weight: 700; font-size: 14px; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;
    }
    .ib-btn-outline:hover, .ib-btn-outline[aria-expanded="true"] { background: var(--theme-purple-light); border-color: var(--theme-purple); text-decoration: none; }
    
    .ib-btn-solid {
        background: var(--theme-purple); color: #fff !important; border: 2px solid var(--theme-purple);
        padding: 10px 25px; border-radius: 50px; font-weight: 700; font-size: 14px; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(111,66,193,0.2);
    }
    .ib-btn-solid:hover { background: var(--theme-purple-dark); border-color: var(--theme-purple-dark); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(111,66,193,0.3); }

    /* Calendar Grid */
    .ib-calendar-grid { background: #fff; border: 1px solid var(--border-color); border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-top: 10px; margin-bottom: 30px; }
    .monthbox { display: inline-block; font-weight: 800; color: var(--theme-purple); font-size: 20px; text-transform: uppercase; margin-bottom: 20px; background:none !important; padding-bottom: 8px; text-decoration: none !important; }
    .ib-days-wrapper { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
    .daybox {
        display: inline-flex; justify-content: center; align-items: center; width: 40px; height: 40px;
        border-radius: 50%; font-size: 14px; font-weight: 700; color: var(--text-dark) !important;
        background: var(--theme-purple-light); text-decoration: none !important; transition: all 0.3s; border: 2px solid transparent;
    }
    .daybox:hover { background: #fff; border-color: var(--theme-purple); color: var(--theme-purple) !important; transform: scale(1.1); }
    .daybox.high { background: var(--theme-purple); color: #fff !important; box-shadow: 0 4px 12px rgba(111,66,193,0.3); border-color: var(--theme-purple); }

    /* Info Cards */
    .ib-info-card { background: #fff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.04); overflow: hidden; height: 100%; border: 1px solid var(--border-color); display: flex; flex-direction: column; transition: transform 0.3s ease; }
    .ib-info-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(111,66,193,0.1); border-color: var(--theme-purple-light); }
    .ib-ic-header { background: linear-gradient(135deg, var(--theme-purple) 0%, var(--theme-purple-dark) 100%); padding: 18px 20px; text-align: center; }
    .ib-ic-header h4 { margin: 0; color: #fff; font-size: 18px; font-weight: 800; letter-spacing: 0.5px; }
    .ib-ic-body { padding: 25px; flex: 1; }
    
    .ib-ic-row { display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-bottom: 1px dashed var(--border-color); }
    .ib-ic-row:last-child { border-bottom: none; padding-bottom: 0; }
    .ib-ic-row:first-child { padding-top: 0; }
    .ib-ic-label { font-weight: 600; color: var(--text-muted); font-size: 14px; display: flex; align-items: center; gap: 10px; }
    .ib-ic-label i { color: var(--theme-purple); width: 16px; text-align: center; }
    .ib-ic-value { font-weight: 700; color: var(--text-dark); font-size: 14px; text-align: right; background: var(--theme-purple-light); padding: 4px 12px; border-radius: 50px; }
    
    /* Error Card */
    .ib-error-card { background: #fff; border: 2px dashed var(--theme-purple); border-radius: 20px; padding: 50px; text-align: center; max-width: 600px; margin: 50px auto; box-shadow: 0 10px 30px rgba(111,66,193,0.08); }
    .ib-error-icon { font-size: 48px; color: var(--theme-purple); margin-bottom: 20px; display: block; }
    .ib-error-card h3 { color: var(--text-dark); font-weight: 800; font-size: 24px; margin-bottom: 15px; }
    .ib-error-card p { color: var(--text-muted); font-size: 15px; margin: 0; }
</style>
    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize;">
                        <span class="breadcrumbs">
                            <a href="<?php echo e(route('front.home')); ?>"><i class="fa fa-home"></i> Home</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <a href="#">Panchang</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <span class="breadcrumbtext text-white">Today's Panchang</span>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>


    <div class="bg-white pb-5">
        <div class="container">
            <div class="row py-3 mt-4">
                <div class="col-12 text-center">
                    <h2 class="ib-page-heading">
                        <?php if($tomorrowActive): ?>
                            Tomorrow’s Panchang <span>(Kal Ka Panchang)</span>
                        <?php else: ?>
                            Today’s Panchang <span>(Aaj Ka Panchang)</span>
                        <?php endif; ?>
                    </h2>
                    <p class="ib-page-desc mt-3">
                        Panchang is the Hindu calendar followed by Vedic astrology, which provides complete detail on each day's Tithis and auspicious and inauspicious timings. Today’s Panchang on Astroway is based on Vijay Vishwa Panchang, which is the rarest of Panchang, used by <?php echo e(ucfirst($professionTitle)); ?>s for hundreds of years. Through Daily Panchang, you can get all the information about the time, date, and day to determine the Muhurat for everything. <?php echo e(ucfirst($professionTitle)); ?>s suggest people should follow the Day Panchang while doing new work or performing any auspicious event.
                    </p>
                </div>
                
                <div class="col-12">
                    <div class="ib-calendar-controls">
                        <a class="ib-btn-outline" data-toggle="collapse" href="#calendarCollapse" role="button" aria-expanded="false" aria-controls="calendarCollapse">
                            <i class="fa-regular fa-calendar"></i> Calendar <i class="fa-solid fa-chevron-down align-middle ml-1" style="font-size: 10px;"></i>
                        </a>
                        <a class="<?php echo e($todayActive ? 'ib-btn-solid' : 'ib-btn-outline'); ?>" href="<?php echo e(route('front.getPanchang')); ?>">
                            <i class="fa-solid fa-clock"></i> TODAY
                        </a>
                        <a class="<?php echo e($tomorrowActive ? 'ib-btn-solid' : 'ib-btn-outline'); ?>" href="<?php echo e(route('front.getPanchang', ['panchangDate' => date('Y-m-d', strtotime('+1 day'))])); ?>">
                            <i class="fa-solid fa-forward-step"></i> TOMORROW
                        </a>
                    </div>
                </div>

                <div class="col-12">
                    <div class="collapse" id="calendarCollapse">
                        <div class="ib-calendar-grid mx-auto" style="max-width: 800px;">
                            <div class="text-center">
                                <a href="<?php echo e(route('front.getPanchang')); ?>" class="monthbox"><?php echo e(date('F Y')); ?></a>
                            </div>
                            <div class="ib-days-wrapper">
                                <?php
                                    $year = date('Y');
                                    $month = date('m');
                                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                ?>
                                <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                                    <?php
                                        $date = sprintf("%02d", $day);
                                        $fullDate = "$year-$month-$date";
                                        $isHigh = request('panchangDate', date('Y-m-d')) == $fullDate;
                                    ?>
                                    <a href="<?php echo e(route('front.getPanchang', ['panchangDate' => $fullDate])); ?>" class="daybox <?php echo e($isHigh ? 'high' : ''); ?>"><?php echo e($day); ?></a>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(!empty($getPanchang['response']['tithi'])): ?>

            <div class="row justify-content-center mt-2">
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="ib-info-card">
                        <div class="ib-ic-header">
                            <h4> Panchang Details</h4>
                        </div>
                        <div class="ib-ic-body">
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-circle-dot"></i> Tithi</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['tithi']['name']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-star"></i> Nakshatra</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['nakshatra']['name']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-pray"></i> Yoga</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['yoga']['name']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-dharmachakra"></i> Karana</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['karana']['name']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-meteor"></i> Rasi</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['rasi']['name']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="ib-info-card">
                        <div class="ib-ic-header">
                            <h4>Planetary & Timing Info</h4>
                        </div>
                        <div class="ib-ic-body">
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-sun" style="color:#f39c12;"></i> Sunrise</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['sun_rise']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-cloud-sun" style="color:#e67e22;"></i> Sunset</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['sun_set']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-moon"></i> Moonrise</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['moon_rise']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-cloud-moon"></i> Moonset</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['moon_set']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-regular fa-moon"></i> Next Full Moon</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['next_full_moon']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-circle"></i> Next New Moon</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['next_new_moon']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-calendar-days"></i> Amanta / Purnimanta</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['masa']['amanta_name']); ?> / <?php echo e($getPanchang['response']['advanced_details']['masa']['purnimanta_name']); ?></div>
                            </div>
                            <div class="ib-ic-row">
                                <div class="ib-ic-label"><i class="fa-solid fa-circle-half-stroke"></i> Paksha</div>
                                <div class="ib-ic-value"><?php echo e($getPanchang['response']['advanced_details']['masa']['paksha']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php else: ?>
                <div class="col-12">
                    <div class="ib-error-card">
                        <i class="fa-solid fa-triangle-exclamation ib-error-icon"></i>
                        <h3>Oops! Panchang Not Found</h3>
                        <p>We couldn't retrieve the Panchang details for the selected date. This might be due to temporary API limits or invalid configuration. Please try again later.</p>
                        <a href="<?php echo e(route('front.getPanchang')); ?>" class="ib-btn-solid mt-4">Reload Today</a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/panchang.blade.php ENDPATH**/ ?>