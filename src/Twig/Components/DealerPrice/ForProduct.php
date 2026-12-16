<?php

/*
 * This file is part of Jedisjeux.
 *
 * (c) Loïc Frémont
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace App\Twig\Components\DealerPrice;

use App\Entity\Dealer;
use App\Entity\DealerPrice;
use App\Repository\DealerPriceRepository;
use App\Repository\DealerRepository;
use Pagerfanta\Pagerfanta;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;

/**
 * Store offers of a game and links to search it in stores, shown in the sidebar of its page.
 */
#[AsTwigComponent(name: 'DealerPrice:ForProduct', template: 'frontend/dealer_price/_list.html.twig')]
final class ForProduct
{
    public int $productId;

    public ?string $productName = null;

    public int $count = 4;

    public function __construct(
        #[Autowire(service: 'app.repository.dealer_price')]
        private readonly DealerPriceRepository $dealerPriceRepository,
        #[Autowire(service: 'app.repository.dealer')]
        private readonly DealerRepository $dealerRepository,
    ) {
    }

    /**
     * @return Pagerfanta<DealerPrice>
     */
    #[ExposeInTemplate('dealer_prices')]
    public function getDealerPrices(): Pagerfanta
    {
        $dealerPrices = $this->dealerPriceRepository->createFilterPaginator(['product' => $this->productId]);
        $dealerPrices->setMaxPerPage($this->count);

        return $dealerPrices;
    }

    /**
     * @return array<array{dealer: Dealer, url: string}>
     */
    #[ExposeInTemplate('dealer_searches')]
    public function getDealerSearches(): array
    {
        if (null === $this->productName || '' === $this->productName) {
            return [];
        }

        return array_map(fn (Dealer $dealer): array => [
            'dealer' => $dealer,
            'url' => (string) $dealer->getSearchUrlFor($this->productName),
        ], $this->dealerRepository->findWithSearchUrl());
    }
}
