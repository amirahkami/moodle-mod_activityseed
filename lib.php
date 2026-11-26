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
 * Library of functions for mod_activityseed.
 *
 * @package    mod_activityseed
 * @copyright  2026 Amir
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Tells Moodle which features this activity supports.
 *
 * @param string $feature FEATURE_xx constant.
 * @return mixed True/false if known, null if unknown.
 */
function activityseed_supports($feature) {
    return match ($feature) {
        FEATURE_MOD_INTRO,
        FEATURE_SHOW_DESCRIPTION,
        FEATURE_COMPLETION_TRACKS_VIEWS => true,
        FEATURE_GRADE_HAS_GRADE => false,
        FEATURE_MOD_PURPOSE => MOD_PURPOSE_CONTENT,
        default => null,
    };
}

/**
 * Saves a new instance.
 *
 * @param stdClass $data Form data.
 * @param mod_activityseed_mod_form|null $mform The form.
 * @return int New instance id.
 */
function activityseed_add_instance($data, $mform = null) {
    global $DB;

    $data->timecreated = time();
    $data->timemodified = $data->timecreated;
    $data->id = $DB->insert_record('activityseed', $data);

    $completiontimeexpected = !empty($data->completionexpected) ? $data->completionexpected : null;
    \core_completion\api::update_completion_date_event(
        $data->coursemodule, 'activityseed', $data->id, $completiontimeexpected);

    return $data->id;
}

/**
 * Updates an instance.
 *
 * @param stdClass $data Form data.
 * @param mod_activityseed_mod_form|null $mform The form.
 * @return bool True on success.
 */
function activityseed_update_instance($data, $mform = null) {
    global $DB;

    $data->id = $data->instance;
    $data->timemodified = time();
    $DB->update_record('activityseed', $data);

    $completiontimeexpected = !empty($data->completionexpected) ? $data->completionexpected : null;
    \core_completion\api::update_completion_date_event(
        $data->coursemodule, 'activityseed', $data->id, $completiontimeexpected);

    return true;
}

/**
 * Deletes an instance.
 *
 * @param int $id Instance id.
 * @return bool True on success.
 */
function activityseed_delete_instance($id) {
    global $DB;

    if (!$DB->record_exists('activityseed', ['id' => $id])) {
        return false;
    }

    $DB->delete_records('activityseed', ['id' => $id]);
    return true;
}
