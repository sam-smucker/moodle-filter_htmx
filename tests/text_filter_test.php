<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace filter_htmx;

use core\context\system;

/**
 * Tests for filter_htmx.
 *
 * @package    filter_htmx
 * @category   test
 * @copyright  2025 Sam Smucker
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class text_filter_test extends \advanced_testcase {
    public function test_text_filter(): void {
        $filter = new text_filter(system::instance(), []);

        // Numberic and empty values are returned unchanged.
        self::assertEquals(345, $filter->filter(345));
        self::assertEquals('', $filter->filter(''));
        self::assertEquals(null, $filter->filter(null));

        // hx-* attributes are stripped from elements.
        $html = '<button hx-get="/endpoint" hx-trigger="click" class="btn btn-primary">Submit</button>';
        $expected = '<button class="btn btn-primary">Submit</button>';
        self::assertEquals($expected, $filter->filter($html));
        self::assertEquals($html, $filter->filter($html, ['noclean' => true]));

        // hx-* attributes are stripped from nested elements.
        $html = '<div hx-post="/endpoint"><p hx-trigger="click" class="d-flex">Text here</p><p class="d-flex">Other text</p></div>';
        $expected = '<div><p class="d-flex">Text here</p><p class="d-flex">Other text</p></div>';
        self::assertEquals($expected, $filter->filter($html));

        // Elements without hx-* attributes are unchanged.
        $html = '<div class="something" data-id="4"><p>Text</p></div>';
        self::assertEquals($html, $filter->filter($html));
    }
}
