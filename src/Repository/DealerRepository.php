<?php

/*
 * This file is part of Jedisjeux
 *
 * (c) Loïc Frémont
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Repository;

use App\Entity\Dealer;
use Pagerfanta\PagerfantaInterface;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;

/**
 * @author Loïc Frémont <loic@mobizel.com>
 */
class DealerRepository extends EntityRepository
{
    /**
     * {@inheritdoc}
     */
    public function createFilterPaginator(?array $criteria = null, ?array $sorting = null): PagerfantaInterface
    {
        $queryBuilder = $this->createQueryBuilder('o');

        if (isset($criteria['query'])) {
            $queryBuilder
                ->andWhere($this->getPropertyName('name like :query'))
                ->setParameter('query', '%'.$criteria['query'].'%');

            unset($criteria['query']);
        }

        if (empty($sorting)) {
            if (!is_array($sorting)) {
                $sorting = [];
            }

            $sorting['name'] = 'asc';
        }

        $this->applyCriteria($queryBuilder, (array) $criteria);
        $this->applySorting($queryBuilder, $sorting);

        return $this->getPaginator($queryBuilder);
    }

    /**
     * @return Dealer[]
     */
    public function findWithSearchUrl(): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.searchUrl IS NOT NULL')
            ->addOrderBy('o.name', 'asc')
            ->getQuery()
            ->getResult();
    }
}
