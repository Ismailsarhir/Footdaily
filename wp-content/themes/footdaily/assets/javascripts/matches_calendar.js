var matches_data_cache = [],today_cached = '';
jQuery(document).ready(function($) {

    // Initialize Flatpickr and store instance
    var fp = flatpickr("#match-date", {
        altInput: true,
        allowInput: false,
        clickOpens: true,
        disableMobile: true,
        dateFormat: "Y-m-d",
        defaultDate: "today",
        altFormat: "F j, Y",
        monthSelectorType: "static",
        weekStart: 1,
        locale: {
            firstDayOfWeek: 1,
            weekdays: {
                shorthand: ["S", "M", "T", "W", "T", "F", "S"],
                longhand: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]
            }
        },
        onReady: updateAll,
        onChange: updateAll_and_Relaod,
        onMonthChange: updateMonthHeader
    });

    // Arrow buttons: navigate one day (desktop + mobile)
    $("#prev-day, #next-day").on("click touchstart", function (e) {
        e.preventDefault();
        if (!fp) return;

        var currentDate = fp.selectedDates[0] || new Date();
        var newDate = new Date(currentDate);
        if ($(this).attr("id") === "prev-day") {
            newDate.setDate(currentDate.getDate() - 1);
        } else {
            newDate.setDate(currentDate.getDate() + 1);
        }
        fp.setDate(newDate, true); // trigger onChange
    });


    // Next button click
    $('#next-week').click(function(e) {
        e.stopPropagation();
        var term_id = 0;
        var current = $('#game-week-dropdown li.active');
        var next = current.next('li');
        if (next.length) {
            current.removeClass('active');
            next.addClass('active');
            $('#game-week-toggle').text(next.text());
            term_id = next.data('term-id');
        }
        reload_matches(term_id);
    });

    // Prev button click
    $('#prev-week').click(function(e) {
        e.stopPropagation();
        var term_id = 0;
        var current = $('#game-week-dropdown li.active');
        var prev = current.prev('li');
        if (prev.length) {
            current.removeClass('active');
            prev.addClass('active');
            $('#game-week-toggle').text(prev.text());
            term_id = prev.data('term-id');
        }
        reload_matches(term_id);
    });

    // Toggle dropdown on wrapper click
    $('.game-week-wrapper').click(function(e) {
        // Only toggle if not clicking on li or buttons
        if (!$(e.target).closest('li, button').length) {
            $('.game-week-dropdown').toggleClass('hiddenb');
            $('.game-week-dropdown').toggleClass('open');
        }
    });

    // Click on a matchweek item
    $('#game-week-dropdown li').click(function(e) {
        e.stopPropagation(); // prevent triggering wrapper click
        $('#game-week-dropdown li').removeClass('active');
        $(this).addClass('active');
        // Update label text
        $('#game-week-toggle').text($(this).text());
        $('.game-week-wrapper').removeClass('open');
        $('#game-week-dropdown').addClass('hiddenb');
        var term_id = $(this).data('term-id');
        reload_matches(term_id);
    });
    matches_cron_time();
});

// Combine friendly label + month header updates
function updateAll(selectedDates, dateStr, instance) {
    updateFriendlyLabel(selectedDates, instance);
    updateMonthHeader(instance);
}

function updateAll_and_Relaod(selectedDates, dateStr, instance){
    updateAll(selectedDates, dateStr, instance);
    reload_matches();
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

// Store intervals to prevent duplicates
var matchTimeIntervals = {};

async function matches_cron_time() {
    await sleep(250);
    
    // Clear all existing intervals first
    Object.keys(matchTimeIntervals).forEach(function(key) {
        if (matchTimeIntervals[key]) {
            clearInterval(matchTimeIntervals[key]);
            delete matchTimeIntervals[key];
        }
    });
    
    $('#matches-container .match-time').each(function() {
        var $el = $(this);
        var utcDateStr = $el.data('utcdate');
        
        if (!utcDateStr) {
            console.warn('Missing UTC date for match-time element');
            return;
        }
        
        var matchDate = convert_to_local_time(utcDateStr);
        
        if (!matchDate || isNaN(matchDate.getTime())) {
            console.error('Invalid date for match:', utcDateStr);
            $el.find('span').text("--");
            return;
        }
        
        var totalMinutes = 90;
        var elementId = $el.attr('id') || 'match-' + Math.random().toString(36).substr(2, 9);
        $el.attr('data-match-id', elementId);

        function updateMatchTime() {
            var now = new Date();
            var diffMs = now - matchDate;
            var diffMinutes = Math.floor(diffMs / 60000);

            // Match hasn't started yet
            if (diffMinutes < 0) {
                $el.find('span').text("0'");
                return;
            }

            // First half (0-44 minutes)
            if (diffMinutes < 45) {
                $el.find('span').text(diffMinutes + "'");
            } 
            // Half-time pause (45-59 minutes)
            else if (diffMinutes >= 45 && diffMinutes < 60) {
                $el.find('span').text("45' (HT)");
            } 
            // Second half (60-104 minutes, which is 45-89 game minutes + 15 min halftime)
            else if (diffMinutes >= 60 && diffMinutes < 105) {
                var secondHalfMinute = diffMinutes - 15; // subtract 15min halftime
                if (secondHalfMinute < totalMinutes) {
                    $el.find('span').text(secondHalfMinute + "'");
                } else if (secondHalfMinute === totalMinutes) {
                    $el.find('span').text(totalMinutes + "'");
                } else {
                    // Stoppage time in second half
                    var stoppage = secondHalfMinute - totalMinutes;
                    $el.find('span').text(totalMinutes + "+" + stoppage + "'");
                }
            } 
            // After match (105+ minutes)
            else {
                var extra = diffMinutes - 105;
                $el.find('span').text("90+" + (extra > 0 ? extra : 0) + "'");
            }
        }

        // Initial update
        updateMatchTime();
        
        // Set up interval - store it to prevent duplicates
        if (matchTimeIntervals[elementId]) {
            clearInterval(matchTimeIntervals[elementId]);
        }
        
        matchTimeIntervals[elementId] = setInterval(updateMatchTime, 60000); // every 1 minute
    });
}



// Friendly input labels: Yesterday / Today / Tomorrow / Full date
function updateFriendlyLabel(selectedDates, instance) {
    if (!selectedDates.length) return;

    const date = selectedDates[0];
    const today = new Date();
    const diffDays = Math.round(
        (new Date(date.getFullYear(), date.getMonth(), date.getDate()) -
            new Date(today.getFullYear(), today.getMonth(), today.getDate())) /
        (24 * 60 * 60 * 1000)
    );

    const labelMap = { "-1": "Yesterday", 0: "Today", 1: "Tomorrow" };
    const formatter = new Intl.DateTimeFormat("en-GB", { weekday: "long", day: "numeric", month: "long" });
    const label = labelMap[diffDays] || formatter.format(date);

    if (instance && instance.altInput) {
        instance.altInput.value = label.charAt(0).toUpperCase() + label.slice(1);
    }
}

function updateMonthHeader(instance) {
    if (!instance || !instance.monthNav) return;
    const monthNav = instance.monthNav.querySelector(".cur-month");
    if (monthNav) {
        monthNav.textContent = instance.l10n.months.longhand[instance.currentMonth];
    }
}

function getTodayFormatted() {
    if(today_cached){
        return today_cached;
    }
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    today_cached = `${year}-${month}-${day}`;
    return today_cached;
}

function reload_matches(term_id = 0){
    let today_key = '';
    let data_ = {
        action: 'get_data_calendar_by_day',
    };
    let date = $('#match-date').val();
    if(term_id != 0)
        data_.term_id = cache_key = term_id;
    else{
        data_.date = cache_key = date;
        today_key = getTodayFormatted();
    }
    
    if(matches_data_cache[cache_key]){
        $('#matches-container').html(matches_data_cache[cache_key]);
        if(cache_key == today_key || term_id){
            matches_cron_time();
        }
        matches_local_times();
        return;
    }
    if(!date && !term_id){
        return;
    }
    $.ajax({
        url: '/',
        type: 'POST',
        dataType: 'json',
        data: data_,
        beforeSend: function() {
            var placeholder = (typeof matches_data !== 'undefined' && matches_data.placeholder_html) 
                ? matches_data.placeholder_html 
                : '<p>Loading matches...</p>';
            $('#matches-container').html(placeholder);
        },
        success: function(response) {
            if (response.success) {
                $('#matches-container').html(response.data.html);
                matches_data_cache[cache_key] = response.data.html;
                if(cache_key == today_key || term_id){
                    matches_cron_time();
                }
                matches_local_times();
            } else {
                $('#matches-container').html('<p>Error loading matches.</p>');
                matches_data_cache[cache_key] = '<p>Error loading matches.</p>';
            }
        },
        error: function() {
            $('#matches-container').html('<p>Request failed.</p>');
        }
    });
}