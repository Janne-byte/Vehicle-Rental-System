<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a record cannot be deleted because other records still depend on it.
 * The message is safe to show to the user.
 */
class ModelInUseException extends RuntimeException {}
