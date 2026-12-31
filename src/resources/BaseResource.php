<?php

// No strict types: the API is not consistent in the types of its ids and numbers, PHP converts them to those of the
// properties when that is possible without losing data.

namespace JCIT\wowza\resources;

use stdClass;

/**
 * The properties have the names of the API. A property is null when the API did not return it, for example the actions
 * of a live stream only return its state. Properties the API adds later are available as well.
 */
#[\AllowDynamicProperties]
abstract class BaseResource
{
    private stdClass $rawData;

    final public function __construct(stdClass $data = new stdClass())
    {
        $this->rawData = $data;

        foreach (get_object_vars($data) as $property => $value) {
            if ($property === 'rawData') {
                continue;
            }

            try {
                $this->{$property} = $value;
            } catch (\TypeError) {
                // An unexpected type should not make the other data unusable, the value is still in the raw data
            }
        }
    }

    /**
     * The data as returned by the API
     */
    public function getRawData(): stdClass
    {
        return $this->rawData;
    }
}
