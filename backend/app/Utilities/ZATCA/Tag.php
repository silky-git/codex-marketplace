<?php

namespace App\Utilities\ZATCA;

class Tag
{
    protected $tag;
    protected $value;

    public function __construct($tag, $value)
    {
        $this->tag = $tag;
        $this->value = $value;
    }

    /**
     * @return int
     */
    public function getTag()
    {
        return $this->tag;
    }

    /**
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * It's important to get the number of bytes of a string instead of the number of characters
     *
     * @return false|int
     */
    public function getLength()
    {
        return strlen($this->value);
    }

    /**
     * @return string Returns a string representing the encoded TLV data structure.
     */
    public function __toString()
    {
        $value = (string) $this->getValue();

        return $this->toHex($this->getTag()) . $this->toHex($this->getLength()) . $value;
    }

    /**
     * To convert the string value to hex.
     *
     * @param $value
     *
     * @return false|string
     */
    protected function toHex($value)
    {
        return pack("H*", sprintf("%02X", $value));
    }

    /**
     * Parse a TLV string and return an array of Tag instances.
     *
     * @param string $tlv The TLV string to parse.
     * @return Tag[] Array of Tag instances.
     * @throws InvalidArgumentException if the TLV string is invalid.
     */
    public static function parseTLV($tlv)
    {
        $tags = [];
        $pos = 0;
        $length = strlen($tlv);

        while ($pos < $length) {
            // Parse the tag
            $tag = hexdec(bin2hex(substr($tlv, $pos, 1)));  // Assuming 1 byte tag for simplicity
            $pos++;

            // Parse the length
            $len = hexdec(bin2hex(substr($tlv, $pos, 1)));  // Assuming 1 byte length for simplicity
            $pos++;

            // Parse the value based on the length
            $value = substr($tlv, $pos, $len);
            $pos += $len;

            // Create a new Tag instance and add to the list
            $tags[] = new self($tag, $value);
        }

        return $tags;
    }
}
