<?php
/**
 * Every text the app shows, translated on the server and handed to the
 * browser with the bootstrap data. The app never contains UI text itself.
 *
 * Placeholders follow sprintf: %s, %d, and %1$s / %2$s for several values.
 *
 * @package TakumiPrivateJournal
 */

defined( 'ABSPATH' ) || exit;

class TKJournal_Strings {

	/**
	 * @return array<string,string> Key => translated text.
	 */
	public static function all() {
		return array(
			// Navigation.
			'nav.main'                 => __( 'Main', 'takumi-private-journal' ),
			'nav.today'                => __( 'Today', 'takumi-private-journal' ),
			'nav.review'               => __( 'Look back', 'takumi-private-journal' ),
			'nav.search'               => __( 'Search', 'takumi-private-journal' ),
			'nav.settings'             => __( 'Settings', 'takumi-private-journal' ),
			'review.calendar'          => __( 'Calendar', 'takumi-private-journal' ),
			'review.timeline'          => __( 'Timeline', 'takumi-private-journal' ),
			'review.otd'               => __( 'On this day', 'takumi-private-journal' ),
			'not_found'                => __( 'Page not found', 'takumi-private-journal' ),
			'back_to_today'            => __( "Back to today's entry", 'takumi-private-journal' ),

			// Common.
			'common.loading'           => __( 'Loading…', 'takumi-private-journal' ),
			'common.load_failed'       => __( 'Could not load.', 'takumi-private-journal' ),
			'common.close'             => __( 'Close', 'takumi-private-journal' ),
			'common.more'              => __( 'Show more', 'takumi-private-journal' ),
			'common.searching'         => __( 'Searching…', 'takumi-private-journal' ),
			'common.no_results'        => __( 'Nothing found.', 'takumi-private-journal' ),
			'common.search_failed'     => __( 'Search failed.', 'takumi-private-journal' ),
			'common.sending'           => __( 'Sending…', 'takumi-private-journal' ),

			// Save status.
			'save.saved'               => __( 'Saved', 'takumi-private-journal' ),
			'save.dirty'               => __( 'Waiting to save', 'takumi-private-journal' ),
			'save.saving'              => __( 'Saving…', 'takumi-private-journal' ),
			'save.offline'             => __( 'Offline (will retry)', 'takumi-private-journal' ),
			'save.error'               => __( 'Not saved (will retry)', 'takumi-private-journal' ),
			'save.conflict'            => __( 'Changed on another device', 'takumi-private-journal' ),

			// Moods.
			'mood.group'               => __( "Today's mood", 'takumi-private-journal' ),
			'mood.1'                   => __( 'Awful', 'takumi-private-journal' ),
			'mood.2'                   => __( 'Bad', 'takumi-private-journal' ),
			'mood.3'                   => __( 'Okay', 'takumi-private-journal' ),
			'mood.4'                   => __( 'Good', 'takumi-private-journal' ),
			'mood.5'                   => __( 'Great', 'takumi-private-journal' ),
			/* translators: %s: mood name, e.g. "Good". */
			'mood.label'               => __( 'Mood: %s', 'takumi-private-journal' ),

			// Day screen.
			/* translators: %s: place name or coordinates. */
			'day.location_map'         => __( 'Show %s on a map', 'takumi-private-journal' ),
			'day.location_remove'      => __( 'Remove the place', 'takumi-private-journal' ),
			'day.prev'                 => __( 'Previous day', 'takumi-private-journal' ),
			'day.next'                 => __( 'Next day', 'takumi-private-journal' ),
			'day.back_today'           => __( 'Go to today', 'takumi-private-journal' ),
			/* translators: %d: number of days in a row with an entry. */
			'day.streak'               => __( '%d-day streak', 'takumi-private-journal' ),
			'day.body'                 => __( 'Entry', 'takumi-private-journal' ),
			'day.placeholder_today'    => __( 'How was your day?', 'takumi-private-journal' ),
			'day.placeholder_other'    => __( 'Write about this day', 'takumi-private-journal' ),
			'day.edit'                 => __( 'Edit', 'takumi-private-journal' ),
			'day.write_this'           => __( 'Write about this day', 'takumi-private-journal' ),
			'day.load_failed_offline'  => __( "This day's entry could not be loaded. You may be offline.", 'takumi-private-journal' ),
			'day.write_anyway'         => __( 'Write anyway (sent when you are back online)', 'takumi-private-journal' ),
			'day.read_empty'           => __( 'Nothing was written on this day.', 'takumi-private-journal' ),
			'day.tools'                => __( 'Writing tools', 'takumi-private-journal' ),
			'day.time'                 => __( 'Time', 'takumi-private-journal' ),
			'day.tags'                 => __( 'Tags', 'takumi-private-journal' ),
			/* translators: %s: number of characters, already formatted. */
			'day.chars'                => __( '%s chars', 'takumi-private-journal' ),
			/* translators: %s: number of characters, already formatted. */
			'day.chars_label'          => __( '%s characters', 'takumi-private-journal' ),
			'day.prompt_hint'          => __( 'Tap to use this question', 'takumi-private-journal' ),

			// Conflict.
			'conflict.title'           => __( 'This entry was changed on another device.', 'takumi-private-journal' ),
			'conflict.body'            => __( 'Choose which version to keep. Saving is paused until you choose, and neither version is lost.', 'takumi-private-journal' ),
			'conflict.mine'            => __( "Keep this device's version", 'takumi-private-journal' ),
			'conflict.theirs'          => __( 'Keep the other version', 'takumi-private-journal' ),
			'conflict.both'            => __( 'Keep both, joined', 'takumi-private-journal' ),

			// Sync notice.
			'sync.conflicts'           => __( 'Days changed on another device:', 'takumi-private-journal' ),
			/* translators: %d: number of days with unsent changes. */
			'sync.pending'             => __( '%d day(s) waiting to be sent. They will be sent when you are back online.', 'takumi-private-journal' ),

			// Photos.
			'photo.button'             => __( 'Photo', 'takumi-private-journal' ),
			/* translators: %d: number of photos. */
			'photo.list'               => __( 'Photos: %d', 'takumi-private-journal' ),
			'photo.enlarge'            => __( 'Enlarge photo', 'takumi-private-journal' ),
			'photo.viewer'             => __( 'Photo', 'takumi-private-journal' ),
			'photo.original'           => __( 'Original size', 'takumi-private-journal' ),
			'photo.delete'             => __( 'Delete', 'takumi-private-journal' ),
			'photo.confirm_delete'     => __( 'Delete this photo? This cannot be undone.', 'takumi-private-journal' ),
			'photo.delete_failed'      => __( 'The photo could not be deleted. Check your connection.', 'takumi-private-journal' ),
			'photo.add_failed'         => __( 'The photo could not be added.', 'takumi-private-journal' ),

			// Tags.
			'tag.list'                 => __( 'Tags', 'takumi-private-journal' ),
			/* translators: %s: tag name. */
			'tag.remove'               => __( 'Remove %s', 'takumi-private-journal' ),
			'tag.add'                  => __( 'Add a tag', 'takumi-private-journal' ),

			// Calendar.
			'cal.prev_month'           => __( 'Previous month', 'takumi-private-journal' ),
			'cal.next_month'           => __( 'Next month', 'takumi-private-journal' ),
			/* translators: %s: date, e.g. "October 14". */
			'cal.written'              => __( '%s, written', 'takumi-private-journal' ),
			/* translators: 1: date, e.g. "October 14", 2: mood name. */
			'cal.written_mood'         => __( '%1$s, written, mood: %2$s', 'takumi-private-journal' ),
			'stats.days'               => __( 'Days written', 'takumi-private-journal' ),
			'stats.chars'              => __( 'Characters', 'takumi-private-journal' ),
			'stats.longest'            => __( 'Longest streak', 'takumi-private-journal' ),
			/* translators: %s: year, already formatted. */
			'heat.label'               => __( 'Entries in %s', 'takumi-private-journal' ),
			/* translators: %d: number of days. */
			'heat.days'                => __( '%d days', 'takumi-private-journal' ),

			// On this day.
			'otd.one'                  => __( 'A year ago today', 'takumi-private-journal' ),
			/* translators: %d: number of years. */
			'otd.many'                 => __( '%d years ago today', 'takumi-private-journal' ),
			/* translators: %s: month and day, e.g. "October 14". */
			'otd.title'                => __( 'Entries on %s', 'takumi-private-journal' ),
			'otd.empty'                => __( 'No entries on this day in past years yet.', 'takumi-private-journal' ),
			/* translators: %s: year, already formatted. */
			'otd.heading_one'          => __( 'A year ago (%s)', 'takumi-private-journal' ),
			/* translators: 1: number of years, 2: year, already formatted. */
			'otd.heading_many'         => __( '%1$d years ago (%2$s)', 'takumi-private-journal' ),

			// Timeline.
			'timeline.title'           => __( 'Timeline', 'takumi-private-journal' ),
			'timeline.by_tag'          => __( 'Filter by tag', 'takumi-private-journal' ),
			'timeline.all_tags'        => __( 'All tags', 'takumi-private-journal' ),
			'timeline.by_mood'         => __( 'Filter by mood', 'takumi-private-journal' ),
			'timeline.all_moods'       => __( 'All moods', 'takumi-private-journal' ),
			'timeline.with_photos'     => __( 'With photos', 'takumi-private-journal' ),
			'timeline.none'            => __( 'No matching entries.', 'takumi-private-journal' ),

			// Search.
			'search.title'             => __( 'Search', 'takumi-private-journal' ),
			'search.placeholder'       => __( 'Search your journal', 'takumi-private-journal' ),
			/* translators: %d: number of results. */
			'search.count'             => __( '%d result(s)', 'takumi-private-journal' ),
			/* translators: %d: number of results shown so far. */
			'search.count_more'        => __( '%d+ results', 'takumi-private-journal' ),

			// Settings.
			'settings.title'           => __( 'Settings', 'takumi-private-journal' ),
			'settings.day_start'       => __( 'Start of the day', 'takumi-private-journal' ),
			'settings.day_start_hint'  => __( 'Entries written before this time belong to the previous day.', 'takumi-private-journal' ),
			'settings.reminder'        => __( 'Reminder', 'takumi-private-journal' ),
			'settings.reminder_hint'   => __( 'One notification, only on days you have not written by this time.', 'takumi-private-journal' ),
			'settings.notify'          => __( 'Send reminders', 'takumi-private-journal' ),
			'settings.time'            => __( 'Time', 'takumi-private-journal' ),
			'settings.test'            => __( 'Send a test notification', 'takumi-private-journal' ),
			'settings.stop_device'     => __( 'Stop notifications on this device', 'takumi-private-journal' ),
			'settings.iphone'          => __( 'On iPhone, notifications arrive only in the app added to the Home Screen from Safari (iOS 16.4 or later).', 'takumi-private-journal' ),
			'settings.push_failed'     => __( 'Notifications could not be set up.', 'takumi-private-journal' ),
			'settings.test_sent'       => __( 'A test notification was sent.', 'takumi-private-journal' ),
			'settings.test_none'       => __( 'There is no device to send to.', 'takumi-private-journal' ),
			'settings.test_failed'     => __( 'The test notification could not be sent.', 'takumi-private-journal' ),
			'push.unsupported'         => __( 'This browser does not support notifications.', 'takumi-private-journal' ),
			'push.insecure'            => __( 'Notifications work only when the site is opened over https.', 'takumi-private-journal' ),
			'push.denied'              => __( 'Notifications are blocked. Allow them in the browser’s site settings.', 'takumi-private-journal' ),
			'push.off'                 => __( 'This device does not receive notifications.', 'takumi-private-journal' ),
			'push.on'                  => __( 'This device receives notifications.', 'takumi-private-journal' ),
			'settings.weather'         => __( 'Weather', 'takumi-private-journal' ),
			'settings.weather_auto'    => __( "Record the day's weather automatically", 'takumi-private-journal' ),
			/* translators: %s: place name. */
			'settings.place'           => __( 'Place: %s', 'takumi-private-journal' ),
			'settings.place_unset'     => __( 'not set', 'takumi-private-journal' ),
			'settings.city'            => __( 'City', 'takumi-private-journal' ),
			'settings.city_example'    => __( 'City name (e.g. Toronto)', 'takumi-private-journal' ),
			'settings.find'            => __( 'Find', 'takumi-private-journal' ),
			'settings.here'            => __( 'Current location', 'takumi-private-journal' ),
			'settings.here_unavailable' => __( 'This device cannot share its location.', 'takumi-private-journal' ),
			'settings.here_getting'    => __( 'Getting your location…', 'takumi-private-journal' ),
			'settings.here_failed'     => __( 'Your location could not be found. Search by city name instead.', 'takumi-private-journal' ),
			'settings.weather_source'  => __( 'Weather comes from Open-Meteo (open-meteo.com), fetched through this server.', 'takumi-private-journal' ),
			'settings.location'        => __( 'Place', 'takumi-private-journal' ),
			'settings.location_auto'   => __( "Add where I am to today's entry", 'takumi-private-journal' ),
			'settings.location_hint'   => __( 'The position is saved with the entry on this site only and is never sent to another service. A place can be removed from the entry with its × button.', 'takumi-private-journal' ),
			'settings.location_denied' => __( 'The position could not be read. Allow location for this site in the browser settings, then try again.', 'takumi-private-journal' ),
			'settings.display'         => __( 'Display', 'takumi-private-journal' ),
			'settings.font_size'       => __( 'Text size', 'takumi-private-journal' ),
			'settings.size_s'          => __( 'Small', 'takumi-private-journal' ),
			'settings.size_m'          => __( 'Medium', 'takumi-private-journal' ),
			'settings.size_l'          => __( 'Large', 'takumi-private-journal' ),
			'settings.font_family'     => __( 'Typeface for reading', 'takumi-private-journal' ),
			'settings.sans'            => __( 'Sans-serif', 'takumi-private-journal' ),
			'settings.serif'           => __( 'Serif', 'takumi-private-journal' ),
			'settings.color'           => __( 'Colours', 'takumi-private-journal' ),
			'settings.color_auto'      => __( 'Match the device', 'takumi-private-journal' ),
			'settings.color_light'     => __( 'Light', 'takumi-private-journal' ),
			'settings.color_dark'      => __( 'Dark', 'takumi-private-journal' ),
			'settings.prompts'         => __( 'Show a question on empty days', 'takumi-private-journal' ),
			'settings.install'         => __( 'Add to the Home Screen', 'takumi-private-journal' ),
			'settings.install_ios'     => __( 'iPhone and iPad: open this site in Safari, tap the Share button, then “Add to Home Screen”.', 'takumi-private-journal' ),
			'settings.install_android' => __( 'Android: open the browser menu and choose “Install app” or “Add to Home screen”.', 'takumi-private-journal' ),
			'settings.install_button'  => __( 'Install the app', 'takumi-private-journal' ),
			'settings.data'            => __( 'Your data', 'takumi-private-journal' ),
			'settings.export'          => __( 'Download everything (ZIP)', 'takumi-private-journal' ),
			'settings.export_hint'     => __( 'Every entry as Markdown and JSON, with photos. Keep a copy somewhere safe.', 'takumi-private-journal' ),
			'settings.import'          => __( 'Import a journal ZIP or JSON file', 'takumi-private-journal' ),
			'settings.import_hint'     => __( 'Days that already have an entry are skipped.', 'takumi-private-journal' ),
			/* translators: 1: number of entries imported, 2: number skipped. */
			'settings.import_done'     => __( 'Imported %1$d, skipped %2$d.', 'takumi-private-journal' ),
			'settings.import_failed'   => __( 'The file could not be imported.', 'takumi-private-journal' ),
			'settings.logout'          => __( 'Log out', 'takumi-private-journal' ),
			'settings.logout_unsent'   => __( 'Some changes have not been sent yet. Log out anyway? They stay on this device and are sent the next time you log in here.', 'takumi-private-journal' ),
			'settings.saved'           => __( 'Saved.', 'takumi-private-journal' ),
			'settings.feedback'        => __( 'Feedback', 'takumi-private-journal' ),
			'settings.report_problem'  => __( 'Report a problem', 'takumi-private-journal' ),
			'settings.request_feature' => __( 'Request a feature', 'takumi-private-journal' ),
			'settings.feedback_hint'   => __( 'Opens a new issue on GitHub with the plugin version, browser and language filled in. Nothing from your journal is included.', 'takumi-private-journal' ),
			'feedback.what_happened'   => __( 'What happened', 'takumi-private-journal' ),
			'feedback.expected'        => __( 'What you expected', 'takumi-private-journal' ),
			'feedback.wish'            => __( 'What you would like', 'takumi-private-journal' ),
			'feedback.why'             => __( 'What it would make easier', 'takumi-private-journal' ),

			// Weather labels by WMO code group.
			'weather.clear'            => __( 'Clear', 'takumi-private-journal' ),
			'weather.partly'           => __( 'Partly cloudy', 'takumi-private-journal' ),
			'weather.cloudy'           => __( 'Cloudy', 'takumi-private-journal' ),
			'weather.fog'              => __( 'Fog', 'takumi-private-journal' ),
			'weather.drizzle'          => __( 'Drizzle', 'takumi-private-journal' ),
			'weather.rain'             => __( 'Rain', 'takumi-private-journal' ),
			'weather.snow'             => __( 'Snow', 'takumi-private-journal' ),
			'weather.thunder'          => __( 'Thunderstorm', 'takumi-private-journal' ),
		);
	}

	/**
	 * Questions offered on an empty day, one per day.
	 *
	 * @return string[]
	 */
	public static function prompts() {
		return array(
			__( 'What made you smile today?', 'takumi-private-journal' ),
			__( 'What took most of your time today?', 'takumi-private-journal' ),
			__( 'Who did you talk to today?', 'takumi-private-journal' ),
			__( 'What did you eat today that you want to remember?', 'takumi-private-journal' ),
			__( 'What went better than expected?', 'takumi-private-journal' ),
			__( 'What would you do differently if you had today again?', 'takumi-private-journal' ),
			__( 'What did you learn today?', 'takumi-private-journal' ),
			__( 'What are you looking forward to tomorrow?', 'takumi-private-journal' ),
			__( 'What tired you out today?', 'takumi-private-journal' ),
			__( 'What is one small thing you are grateful for?', 'takumi-private-journal' ),
			__( 'What did you notice on the way somewhere today?', 'takumi-private-journal' ),
			__( 'What did the children say or do today?', 'takumi-private-journal' ),
			__( 'What was the weather like, and how did it feel?', 'takumi-private-journal' ),
			__( 'What did you finish today?', 'takumi-private-journal' ),
			__( 'What is on your mind right now?', 'takumi-private-journal' ),
			__( 'What did you read, watch or listen to?', 'takumi-private-journal' ),
			__( 'What made you laugh?', 'takumi-private-journal' ),
			__( 'Was there a moment you felt calm today?', 'takumi-private-journal' ),
			__( 'What worried you, and how big does it feel now?', 'takumi-private-journal' ),
			__( 'What did you do for your body today?', 'takumi-private-journal' ),
			__( 'What surprised you today?', 'takumi-private-journal' ),
			__( 'Who helped you, or whom did you help?', 'takumi-private-journal' ),
			__( 'What do you want to remember about this week?', 'takumi-private-journal' ),
			__( 'What did you put off, and why?', 'takumi-private-journal' ),
			__( 'Where were you at three o’clock this afternoon?', 'takumi-private-journal' ),
			__( 'What sound, smell or colour stood out today?', 'takumi-private-journal' ),
			__( 'What would you tell yourself a year from now?', 'takumi-private-journal' ),
			__( 'What was the best part of the evening?', 'takumi-private-journal' ),
			__( 'What is something you want to try soon?', 'takumi-private-journal' ),
			__( 'Describe today in three words, then explain one.', 'takumi-private-journal' ),
		);
	}
}
