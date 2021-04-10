<?php

namespace App\Controller;

use App\Entity\Player;
use App\Form\SettingsPlayerType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Class PlayerController
 * @package App\Controller
 *
 * @Route(
 *     "/{_locale}",
 *     requirements={
 *         "_locale": "%app.supported_locales%",
 *     })
 */
class PlayerController extends AbstractController
{
    /**
     * @Route("/settings", name="settings.display")
     * @param Request $request
     * @param TranslatorInterface $translator
     * @return Response
     */
    public function displaySettings(Request $request,
                                    TranslatorInterface $translator): Response
    {
        /** @var Player $loggedPlayer */
        $loggedPlayer = $this->getUser();

        //form to see his settings
        $form = $this->createForm(SettingsPlayerType::class, $loggedPlayer);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            $loggedPlayer->setUpdatedAt(new \DateTime('now'));
            $em = $this->getDoctrine()->getManager();
            $em->persist($loggedPlayer);
            $em->flush();

            $this->addFlash('success',
                $translator->trans('flash.message.settings_updated.success'));

            return $this->redirectToRoute('settings.display');
        }

        //Display form
        return $this->render('player/display.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
