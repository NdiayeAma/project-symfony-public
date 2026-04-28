<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\InfosStand;
use App\Repository\EvenementRepository;
use App\Repository\HallRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InfosStandControleurController extends AbstractController
{
    #[Route('/evenement/{id}/formulaire', name: 'app_infos_stand_controleur')]
    public function index(EvenementRepository $evenementRepository, int $id): Response
    {
        $evenement = $evenementRepository->find($id);
        $imageUrl = null;
        if ($evenement) {
            $logo = $evenement->getLogo();
            if ($logo) {
                $projectDir = $this->getParameter('kernel.project_dir');
                $imageUrl = $this->base64EncodeImage($projectDir . '/public/uploads/' . $logo->getNom());
            }
        }
        return $this->render('infos_stand_controleur/index.html.twig', [
            'evenement' => $evenement,
            'imageUrl' => $imageUrl,
        ]);
    }

    private function base64EncodeImage($imagePath)
    {
        if (!file_exists($imagePath)) {
            return null;
        }

        $type = pathinfo($imagePath, PATHINFO_EXTENSION);
        $data = file_get_contents($imagePath);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        return $base64;
    }

    #[Route('/stand/new', name: 'stand_new')]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        EvenementRepository $evenementRepo,
        HallRepository $hallRepo
    ): Response {
        if (!$request->isMethod('POST')) {
            return new Response('❌ Méthode non autorisée. Utilisez POST uniquement.', 405);
        }

        $data = $request->request->all('stand');
        $evenementid = $data['evenement'];

        $stand = new InfosStand();
        $stand->setNom($data['nom']);
        $stand->setNumero($data['numero'] ?? null);
        $stand->setCommentaire($data['commentaire'] ?? null);

        $stand->setQrCodeScanne(isset($data['qrCodeScanne']));
        $stand->setRestaurateurSensibilise(isset($data['restaurateurSensibilise']));
        $stand->setProducteurBiodechet(isset($data['producteurBiodechet']));
        $stand->setProducteurGraisse(isset($data['producteurGraisse']));
        $stand->setProducteurHuile(isset($data['producteurHuile']));

        // Récupérer l'objet événement
        if (!empty($data['evenement'])) {
            $evenement = $evenementRepo->find($data['evenement']);
            if ($evenement) {
                $stand->setEvenement($evenement);
            }
        }

        // Récupérer l'objet hall
        if (!empty($data['hall'])) {
            $hall = $hallRepo->find($data['hall']);
            if ($hall) {
                $stand->setHallstand($hall);
            }
        }

        $em->persist($stand);
        $em->flush();

        $this->addFlash('success', 'Stand enregistré avec succès ✅');

        return $this->redirectToRoute('app_infos_stand_controleur', [
            'id' => $evenementid
        ]);
    }
}
