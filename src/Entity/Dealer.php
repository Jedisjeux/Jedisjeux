<?php

/**
 * This file is part of Jedisjeux project.
 *
 * (c) Loïc Frémont
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Resource\Model\ResourceInterface;
use Sylius\Resource\Metadata\AsResource;
use Sylius\Resource\Metadata\Create;
use Sylius\Resource\Metadata\Delete;
use Sylius\Resource\Metadata\Index;
use Sylius\Resource\Metadata\Show;
use Sylius\Resource\Metadata\Update;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @author Loïc Frémont <loic@mobizel.com>
 */
#[ORM\Entity]
#[ORM\Table(name: 'jdj_dealer')]
#[AsResource(
    alias: 'app.dealer',
    section: 'backend',
    templatesDir: '@SyliusAdminUi/crud',
    routePrefix: '/admin',
    vars: [
        'subheader' => 'app.ui.manage_dealers',
        'templates' => ['form' => 'backend/dealer/_form.html.twig'],
    ],
    operations: [
        new Index(grid: 'app_backend_dealer', vars: ['icon' => 'building']),
        new Create(redirectToRoute: 'app_backend_dealer_update'),
        new Update(redirectToRoute: 'app_backend_dealer_update'),
        new Show(),
        new Delete(),
    ],
)]
class Dealer implements ResourceInterface
{
    use IdentifiableTrait;

    /**
     * @var string
     */
    #[ORM\Column(type: 'string', unique: true)]
    #[Assert\NotBlank]
    private $code;

    /**
     * @var string
     */
    #[ORM\Column(type: 'string')]
    #[Assert\NotBlank]
    private $name;

    /**
     * Search page of the dealer, with a {query} placeholder replaced by the name of the game.
     */
    #[ORM\Column(type: 'string', nullable: true)]
    #[Assert\Length(max: 255)]
    #[Assert\Regex(pattern: '~^https?://\S*\{query\}\S*$~', message: 'app.dealer.search_url.invalid')]
    private ?string $searchUrl = null;

    /**
     * @var DealerImage
     */
    #[ORM\OneToOne(targetEntity: DealerImage::class, cascade: ['persist'])]
    #[Assert\Type(type: 'App\Entity\DealerImage')]
    #[Assert\Valid]
    private $image;

    /**
     * @var PriceList
     */
    #[ORM\OneToOne(targetEntity: PriceList::class, mappedBy: 'dealer', cascade: ['persist', 'merge', 'remove'])]
    #[Assert\Type(type: 'App\Entity\PriceList')]
    #[Assert\Valid]
    private $priceList;

    /**
     * @var ArrayCollection|PubBanner[]
     */
    #[ORM\OneToMany(targetEntity: PubBanner::class, mappedBy: 'dealer', orphanRemoval: true, cascade: ['persist', 'merge', 'remove'])]
    private $pubBanners;

    /**
     * @var Collection|DealerContact[]
     */
    #[ORM\OneToMany(targetEntity: DealerContact::class, mappedBy: 'dealer', orphanRemoval: true, cascade: ['persist', 'merge', 'remove'])]
    private $contacts;

    /**
     * Dealer constructor.
     */
    public function __construct()
    {
        $this->contacts = new ArrayCollection();
        $this->pubBanners = new ArrayCollection();
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): void
    {
        $this->code = $code;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getSearchUrl(): ?string
    {
        return $this->searchUrl;
    }

    public function setSearchUrl(?string $searchUrl): void
    {
        $this->searchUrl = $searchUrl;
    }

    public function getSearchUrlFor(string $query): ?string
    {
        if (null === $this->searchUrl) {
            return null;
        }

        return str_replace('{query}', rawurlencode($query), $this->searchUrl);
    }

    public function getImage(): ?DealerImage
    {
        return $this->image;
    }

    /**
     * @param DealerImage $image
     */
    public function setImage(?DealerImage $image): void
    {
        $this->image = $image;
    }

    public function hasPriceList(): bool
    {
        return null !== $this->priceList;
    }

    public function getPriceList(): ?PriceList
    {
        return $this->priceList;
    }

    public function setPriceList(?PriceList $priceList): void
    {
        $priceList->setDealer($this);
        $this->priceList = $priceList;
    }

    /**
     * @return PubBanner[]|Collection
     */
    public function getPubBanners(): Collection
    {
        return $this->pubBanners;
    }

    public function hasPubBanner(PubBanner $pubBanner): bool
    {
        return $this->pubBanners->contains($pubBanner);
    }

    public function addPubBanner(PubBanner $pubBanner): void
    {
        if (!$this->hasPubBanner($pubBanner)) {
            $pubBanner->setDealer($this);
            $this->pubBanners->add($pubBanner);
        }
    }

    public function removePubBanner(PubBanner $pubBanner): void
    {
        $this->pubBanners->removeElement($pubBanner);
        $pubBanner->setDealer(null);
    }

    /**
     * @return DealerContact[]|Collection
     */
    public function getContacts(): Collection
    {
        return $this->contacts;
    }

    public function hasContact(DealerContact $contact): bool
    {
        return $this->contacts->contains($contact);
    }

    public function addContact(DealerContact $contact): void
    {
        if (!$this->hasContact($contact)) {
            $contact->setDealer($this);
            $this->contacts->add($contact);
        }
    }

    public function removeContact(DealerContact $contact): void
    {
        $this->contacts->removeElement($contact);
        $contact->setDealer(null);
    }

    /**
     * {@inheritdoc}
     */
    public function __toString(): string
    {
        return (string) $this->getName();
    }
}
