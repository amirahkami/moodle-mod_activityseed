<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Activity view page.
 *
 * @package    mod_activityseed
 * @copyright  2026 Amir
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');

$id = required_param('id', PARAM_INT); // Course module id.

[$course, $cm] = get_course_and_cm_from_cmid($id, 'activityseed');
$activityseed = $DB->get_record('activityseed', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/activityseed:view', $context);

// Mark as viewed (for "completion on view").
$completion = new completion_info($course);
$completion->set_module_viewed($cm);

$PAGE->set_url('/mod/activityseed/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($activityseed->name));
$PAGE->set_heading(format_string($course->fullname));

echo $OUTPUT->header();

// Your activity content goes here.

echo $OUTPUT->footer();