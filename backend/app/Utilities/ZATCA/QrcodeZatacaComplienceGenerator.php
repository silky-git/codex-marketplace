<?php
namespace App\Utilities\ZATCA;

use InvalidArgumentException;

class QrcodeZatacaComplienceGenerator
{
    /**
     * @var Tag|Tag[] $data The data or list of tags
     */
    protected $data = [];

    /**
     * @param  Tag|Tag[]  $data  The data or list of tags
     *
     * @throws InvalidArgumentException If the TLV data structure
     *         contains other data than arrays and Tag instances.
     */
    private function __construct($data)
    {
        $this->data = array_filter($data, function ($tag) {
            return $tag instanceof Tag;
        });

        if (\count($this->data) === 0) {
            throw new InvalidArgumentException('incorrect data');
        }
    }

    /**
     * Initial the generator from list of tags.
     *
     * @param  Tag[]  $data  The list of tags
     *
     * @return GenerateQrCode
     */
    public static function fromArray(array $data): QrcodeZatacaComplienceGenerator
    {
        return new self($data);
    }

    /**
     * Encodes an TLV data structure.
     *
     * @return string Returns a string representing the encoded TLV data structure.
     */
    public function toTLV(): string
    {
        return implode('', array_map(function ($tag) {
            return (string) $tag;
        }, $this->data));
    }

    /**
     * Encodes an TLV as base64
     *
     * @return string Returns the TLV as base64 encode.
     */
    public function toBase64(): string
    {
        return base64_encode($this->toTLV());
    }

      /**
     * Decodes a base64-encoded TLV structure back into Tag instances.
     *
     * @param string $base64 The base64-encoded TLV data.
     * @return Tag[] An array of Tag instances.
     */
    public static function fromBase64(string $base64): array
    {
        $tlv = base64_decode($base64);
        // Assuming we have a method that parses TLV data into Tag objects
        return Tag::parseTLV($tlv); // This should parse the TLV string and return an array of Tag objects
    }

}
