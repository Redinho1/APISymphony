<?php
namespace App\Controller\API;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\Concurrent;
use App\Repository\ConcurrentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Annotation\Groups;


class ApiConcurrentController extends AbstractController {
    #[Route('/api/concurrents', methods:["GET"])]
    public function getAllConcurrents(ConcurrentRepository $repository) : JsonResponse {
        // récupérer tous les concurrents
        $concurrents = $repository->findAll();
        if(empty($concurrents))
        {
            // renvoyer les données en JSON avec aucun concurrent
            return $this->json(['200 – Aucun Concurrent'], 200);
        }
        else {
            // renvoyer les données en JSON
            return $this->json($concurrents, Response::HTTP_OK, [], ['groups' => 'Concurrents.Read']);
        }
    }

    #[Route('/api/concurrents/{dossard}', methods :['GET'])]
    public function getConcurrentByDossard(ConcurrentRepository $repository, string $dossard) : JsonResponse {
        // récupérer le concurrent par son dossard
        $concurrent = $repository->find($dossard);
        // renvoyer les données en JSON
        return $this->json($concurrent, Response::HTTP_OK, [], ['groups' => 'Concurrents.Read']);
    }

    #[Route('/api/concurrents', methods :["POST"])]
    public function createConcurrent(Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer) : JsonResponse {
        //récupérer le contenu JSON de la requête
        $data = $request->getContent();
        try {
            // désérialiser le JSON en une instance de l'entité Concurrent
            $concurrent = $serializer->deserialize($data, Concurrent::class, 'json');
            // enregistrer le nouveau Concurrent dans la base de données
            $entityManager->persist($concurrent);
            $entityManager->flush();
            // envoyer réponse de succès de la création
            return $this->json( 'Création Concurrent réussie', Response::HTTP_CREATED);
            }
        catch (\Exception $e) {
            return new JsonResponse( ['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/api/concurrents/{dossard}', methods :["PUT", "PATCH"])]
    public function updateConcurrent(string $dossard, Request $request, EntityManagerInterface $entityManager, SerializerInterface $serializer) : JsonResponse {
        //trouver le concurrent dans la base de données
        $concurrent = $entityManager->getRepository(Concurrent::class)->find($dossard);
        if (!$concurrent) {
            return $this->json('Le concurrent n\'existe pas', Response::HTTP_NOT_FOUND);
        }
        //récupérer le contenu JSON de la requête
        $dataConcurrent = $request->getContent();
        try {
            //désérialiser le JSON et mise à jour de l'entité Concurrent
            $serializer->deserialize($dataConcurrent, Concurrent::class, 'json', ['object_to_populate' => $concurrent]);
            //enregistrer le concurrent modifié dans la base de données
            $entityManager->flush();
            //envoyer réponse de succès de la mise à jour
            return $this->json('Mise à jour Concurrent réussie', Response::HTTP_OK);
        }
        catch(\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()],
            Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/api/concurrents/{dossard}', methods :["DELETE"])]
    public function deleteConcurrent(string $dossard, EntityManagerInterface $entityManager) : JsonResponse {
        //récupère l'entité à supprimer
        $concurrent = $entityManager->getRepository(Concurrent::class)->find($dossard);
        //vérifie si l'entité existe
        if(!$concurrent) {
            return $this->json('le concurrent n\'existe pas',Response::HTTP_NOT_FOUND);
        }
        //supprime l'entité de la base de données
        $entityManager->remove($concurrent);
        $entityManager->flush();
        //retourne une réponse HTTP 204 No Content
        return $this->json(null,Response::HTTP_NO_CONTENT);
    }

    #[Route('/api/concurrentsSearch', methods :["GET"])]
    public function getConcurrentsByCategorie(Request $request, ConcurrentRepository $repository) : JsonResponse {
        //récupérer la catégorie depuis les paramètres de requête
        $categorie = $request->query->get('categorie');
        //vérifier que le paramètre a bien été passé
        if(!$categorie || strlen($categorie) == 0) {
            return $this->json("Paramètre categorie manquant", Response::HTTP_BAD_REQUEST);
        }
        //récupérer les concurrents de la catégorie spécifiée
        $concurrents = $repository->findByCategorie($categorie);
        //si aucun concurrent n'est trouvé
        if(empty($concurrents)) {
            return $this->json("Aucun concurrent pour cette catégorie", Response::HTTP_NOT_FOUND);
        }
        return $this->json($concurrents, Response::HTTP_OK);
    }
    public function getConcurrentsByGenre(Request $request, ConcurrentRepository $repository) : JsonResponse {
        //récupérer le genre depuis les paramètres de requête
        $genre = $request->query->get('genre');
        //vérifier que le paramètre a bien été passé
        if(!$genre || strlen($genre) == 0) {
            return $this->json("Paramètre genre manquant", Response::HTTP_BAD_REQUEST);
        }
        //récupérer les concurrents de la catégorie spécifiée
        $concurrents = $repository->findByGenre($genre);
        //si aucun concurrent n'est trouvé
        if(empty($concurrents)) {
            return $this->json("Aucun concurrent pour ce genre", Response::HTTP_NOT_FOUND);
        }
        return $this->json($concurrents, Response::HTTP_OK);
    }
}

?>