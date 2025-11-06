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
    matches_local_times();
    matches_cron_time();
});

function convert_to_local_time(utcTime){
    const localTime = new Date(utcTime);
    return localTime.toLocaleString();
}

// Combine friendly label + month header updates
function updateAll(selectedDates, dateStr, instance) {
    updateFriendlyLabel(selectedDates, instance);
    updateMonthHeader(instance);
}

function updateAll_and_Relaod(selectedDates, dateStr, instance){
    updateAll(selectedDates, dateStr, instance);
    reload_matches();
}


function matches_local_times() {
    $('#matches-container .match-status .match-date').each(function() {
        var $el = $(this);
        var localDate = new Date(convert_to_local_time($el.data('utcdate')));
        var hours = localDate.getHours().toString().padStart(2, '0');
        var minutes = localDate.getMinutes().toString().padStart(2, '0');
        $el.text(hours + ':' + minutes);
    });
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function matches_cron_time() {
    await sleep(250);
    $('#matches-container .match-time').each(function() {
        var $el = $(this);
        var utcDateStr = convert_to_local_time($el.data('utcdate'));
        var matchDate = new Date(utcDateStr);
        // Assume normal match duration 45*2 = 90 minutes
        var totalMinutes = 90;

        // Start the cron exactly at match start time
        var diffMs = matchDate - new Date();
        if (diffMs < 0) diffMs = 0;

        function updateMatchTime() {
            var now = new Date();
            var diffMinutes = Math.floor((now - matchDate) / 60000);

            if (diffMinutes < 0) {
                $el.find('span').text("0'"); // not started yet
            } else if (diffMinutes <= totalMinutes) {
                $el.find('span').text(diffMinutes + "'");
            } else {
                // Extra time or match finished
                $el.find('span').text(totalMinutes + "+"); // you can show '+' or actual extra minutes
            }
        }

        setTimeout(function() {
            updateMatchTime(); // run immediately at start
            var intervalId = setInterval(updateMatchTime, 1000); // update every second
        }, diffMs);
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
            $('#matches-container').html(matches_data.placeholder_html);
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