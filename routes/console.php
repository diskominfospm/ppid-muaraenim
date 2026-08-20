<?php

use Illuminate\Support\Facades\Schedule;

// SLA Reminder — jalankan setiap hari kerja jam 08:00
Schedule::command('ppid:sla-reminder')->weekdays()->at('08:00');
