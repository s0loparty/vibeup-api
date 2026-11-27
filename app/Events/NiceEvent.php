<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NiceEvent implements ShouldBroadcast
{
	use Dispatchable, InteractsWithSockets, SerializesModels;

	/**
	 * The name of the queue connection to use when broadcasting the event.
	 *
	 * @var string
	 */
	public $connection = 'redis';

	/**
	 * The name of the queue on which to place the broadcasting job.
	 *
	 * @var string
	 */
	public $queue = 'default';

	/**
	 * Create a new event instance.
	 */
	public function __construct(
		public string $meme
	) {
		//
	}

	/**
	 * Get the channels the event should broadcast on.
	 *
	 * @return array<int, Channel>
	 */
	public function broadcastOn(): array
	{
		return [
			new Channel('nice-channel'),
		];
	}

	public function broadcastWith(): array
	{
		return [
			'meme' => $this->meme,
		];
	}
}
