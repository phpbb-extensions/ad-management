<?php
/**
 *
 * Advertisement management. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2017 phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbb\ads\tests\ad;

use phpbb\ads\ad\manager;
use phpbb\config\config;
use phpbb\db\driver\driver_interface;
use phpbb_database_test_case;

class ad_base extends phpbb_database_test_case
{
	/** @var driver_interface */
	protected driver_interface $db;

	/** @var \phpbb\user */
	protected $user;

	/** @var string */
	protected string $ads_table;

	/** @var string */
	protected string $ad_locations_table;

	/** @var string */
	protected string $ad_group_table;

	/**
	 * {@inheritDoc}
	 */
	protected static function setup_extensions(): array
	{
		return array('phpbb/ads');
	}

	/**
	 * {@inheritDoc}
	 */
	public function getDataSet()
	{
		return $this->createXMLDataSet(__DIR__ . '/../fixtures/ad.xml');
	}

	/**
	 * {@inheritDoc}
	 */
	protected function setUp(): void
	{
		parent::setUp();

		$this->db = $this->new_dbal();
		$this->user = $this->createMock('\phpbb\user');
		$this->user->timezone = new \DateTimeZone('UTC');
		$current_time = new \DateTime('now', new \DateTimeZone('UTC'));
		$this->user->method('create_datetime')->willReturn($current_time);
		$this->user->method('get_timestamp_from_format')->willReturn($current_time->getTimestamp());
		$this->ads_table = 'phpbb_ads';
		$this->ad_locations_table = 'phpbb_ad_locations';
		$this->ad_group_table = 'phpbb_ad_group';
	}

	/**
	 * Returns fresh new ad manager.
	 *
	 * @return    manager    Ad manager
	 */
	public function get_manager(): manager
	{
		$notifications = $this->createMock(\phpbb\notification\manager::class);
		$notifications->method('get_method_class')->with('notification.method.email')
			->willReturn($this->createMock(\phpbb\notification\method\method_interface::class));

		return new manager($this->db, $notifications, $this->user, $this->ads_table, $this->ad_locations_table, $this->ad_group_table);
	}
}
