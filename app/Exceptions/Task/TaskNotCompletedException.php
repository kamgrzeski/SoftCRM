<?php

namespace App\Exceptions\Task;

use RuntimeException;

/**
 * Class TaskNotCompletedException
 *
 * Thrown when a task that is not completed is about to be deleted.
 */
class TaskNotCompletedException extends RuntimeException {}
