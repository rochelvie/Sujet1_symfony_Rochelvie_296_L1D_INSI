<?php

namespace App\Repository;

use App\Entity\Etudiant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Etudiant avec méthode de recherche
 * @extends ServiceEntityRepository<Etudiant>
 */
class EtudiantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etudiant::class);
    }

    /**
     * Recherche les étudiants par nom ou prénom
     * @param string $searchTerm Le terme de recherche (nom ou prénom)
     * @return Etudiant[] Tableau des étudiants trouvés
     */
    public function searchByNomOrPrenom(string $searchTerm): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.nom LIKE :term')
            ->orWhere('e.prenom LIKE :term')
            ->orWhere('e.email LIKE :term')
            ->orWhere('e.classe LIKE :term')
            ->setParameter('term', '%' . $searchTerm . '%')
            ->orderBy('e.nom', 'ASC')
            ->addOrderBy('e.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne tous les étudiants triés par nom
     * @return Etudiant[] Tableau de tous les étudiants
     */
    public function findAllOrderedByNom(): array
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.nom', 'ASC')
            ->addOrderBy('e.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche les étudiants par classe
     * @param string $classe La classe
     * @return Etudiant[] Tableau des étudiants de la classe
     */
    public function findByClasse(string $classe): array
    {
        return $this->findBy(['classe' => $classe]);
    }
}
