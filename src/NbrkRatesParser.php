<?php

declare(strict_types=1);

namespace App;

use App\Exception\NbrkRatesParserException;
use Exception;
use http\Env;
use SimpleXMLElement;

final class NbrkRatesParser
{
    /**
     * @throws NbrkRatesParserException
     */
    public function __construct(
        private readonly string $url = 'https://www.nationalbank.kz/rss/rates_all.xml'
    ) {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new NbrkRatesParserException('Некорректный URL');
        }
    }

    /**
     * @throws NbrkRatesParserException
     */
    public function getRates(): array
    {
        $xml = $this->loadXml();

        if (!isset($xml->channel->item)) {
            throw new NbrkRatesParserException('Ошибка парсинга XML');
        }

        $rates = [];

        foreach ($xml->channel->item as $item) {
            $rates[] = $this->mapItemToRate($item);
        }

        return $rates;
    }

    /**
     * @throws NbrkRatesParserException
     */
    public function printRatesAsJson(): string
    {
        return json_encode(
            $this->getRates(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * @throws NbrkRatesParserException
     */
    private function loadXml(): SimpleXMLElement
    {
        $content = file_get_contents($this->url);

        if ($content === false) {
            throw new NbrkRatesParserException('Не удалось загрузить XML');
        }

        $xml = simplexml_load_string($content);

        if ($xml === false) {
            throw new NbrkRatesParserException('Некорректный XML');
        }

        return $xml;
    }

    private function mapItemToRate(SimpleXMLElement $item): array
    {
        return [
            'title'   => isset($item->title) ? (string) $item->title : '',
            'pubDate' => isset($item->pubDate) ? (string) $item->pubDate : '',
            'rate'    => isset($item->description) ? (float) $item->description : 0.0,
            'quant'   => isset($item->quant) ? (int) $item->quant : 1,
            'code'    => isset($item->index) ? (string) $item->index : '',
            'change'  => isset($item->change) ? (float) $item->change : 0.0,
        ];
    }
}
