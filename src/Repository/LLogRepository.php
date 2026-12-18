<?php

namespace App\Repository;

use App\Entity\LAcces;
use App\Entity\LControleur;
use App\Entity\LLog;
use App\Entity\LTable;
use App\Entity\LUtilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LLog::class);
    }

    public function enregistrerLog(string $login, string $role, string $nomControleur,
        ?string $nomTable, string $libelleAcces, ?string $message = null): LLog
    {
        $entityManager = $this->getEntityManager();

        // 1. L'utilisateur : on le cherche, on le crée s'il n'existe pas encore
        $unUtilisateur = $entityManager->getRepository(LUtilisateur::class)->findOneBy(['login' => $login]);
        if ($unUtilisateur === null) {
            $unUtilisateur = new LUtilisateur();
            $unUtilisateur->setLogin($login);
            $unUtilisateur->setRole($role);
            $entityManager->persist($unUtilisateur);
        }

        // 2. Les données préexistantes (question 5)
        $unControleur = $entityManager->getRepository(LControleur::class)->findOneBy(['nomC' => $nomControleur]);
        $unAcces = $entityManager->getRepository(LAcces::class)->findOneBy(['libelleA' => $libelleAcces]);
        $uneTable = $nomTable === null ? null
            : $entityManager->getRepository(LTable::class)->findOneBy(['nomT' => $nomTable]);
        if ($unControleur === null || $unAcces === null || ($nomTable !== null && $uneTable === null)) {
            throw new \InvalidArgumentException("Valeur de log inconnue : $nomControleur / $nomTable / $libelleAcces");
        }

        // 3. La ligne de log
        $unLog = new LLog();
        $unLog->setDateHeure(new \DateTime());
        $unLog->setMessage($message);
        $unLog->setUnUtilisateur($unUtilisateur);
        $unLog->setUnControleur($unControleur);
        $unLog->setUneTable($uneTable);
        $unLog->setUnAcces($unAcces);
        $entityManager->persist($unLog);
        $entityManager->flush();

        return $unLog;
    }

    public function derniersLogs(int $nombre = 50): array
    {
        return $this->createQueryBuilder('l')
            ->orderBy('l.dateHeure', 'DESC')
            ->setMaxResults($nombre)
            ->getQuery()
            ->getResult();
    }
}
