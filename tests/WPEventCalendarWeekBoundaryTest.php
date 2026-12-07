<?php

use PHPUnit\Framework\TestCase;

class WPEventCalendarWeekBoundaryTest extends TestCase {

	public function test_all_day_event_crossing_month_appears_in_both_weeks() {
		$GLOBALS['wp_event_calendar_test_options']['start_of_week'] = 1;
		$post = (object) array( 'ID' => 123 );
		$weeks = array(
			array(
				'request' => array( 'cy' => 2026, 'cm' => 10, 'cd' => 31 ),
				'cells'   => array( 5, 6 )
			),
			array(
				'request' => array( 'cy' => 2026, 'cm' => 11, 'cd' => 2 ),
				'cells'   => array( 0 )
			)
		);

		foreach ( $weeks as $week ) {
			$_REQUEST = $week['request'];
			$table    = new WP_Event_Calendar_Test_Week_Boundary_Table();
			$table->add_all_day_event( $post );

			foreach ( $week['cells'] as $cell ) {
				$this->assertArrayHasKey( $cell, $table->all_day_items );
				$this->assertArrayHasKey( $post->ID, $table->all_day_items[ $cell ] );
			}

			$this->assertSame( $week['cells'], array_keys( $table->all_day_items ) );
		}
	}
}

class WP_Event_Calendar_Test_Week_Boundary_Table extends WP_Event_Calendar_Week_Table {

	public function add_all_day_event( $post ) {
		$this->item_start   = strtotime( '2026-10-31 00:00:00' );
		$this->item_end     = strtotime( '2026-11-02 00:00:00' );
		$this->item_all_day = true;
		$this->item_days    = 3;

		$this->setup_item( $post );
	}

	protected function setup_pointer( $post = false, $day = 1 ) {
	}
}
