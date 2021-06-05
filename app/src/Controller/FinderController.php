<?php


namespace App\Controller;


use App\Entity\Player;
use App\Form\BecomePlayerRequesterType;
use App\Form\ContactPlayerType;
use App\Form\FinderType;
use App\Form\RevokePlayerRequesterType;
use App\Model\PlayerRequester;
use App\Service\FinderService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

/**
 * Class FinderController
 * @package App\Controller
 *
 * @Route(
 *     "/{_locale}/mate-finder",
 *     requirements={
 *         "_locale": "%app.supported_locales%",
 *     })
 */
class FinderController extends AbstractController
{

    private EntityManagerInterface $em;

    private VerifyEmailHelperInterface $verifyEmailHelper;

    private LoggerInterface $logger;

    /**
     * FinderController constructor.
     * @param EntityManagerInterface $em
     * @param VerifyEmailHelperInterface $verifyEmailHelper
     * @param LoggerInterface $logger
     */
    public function __construct(EntityManagerInterface $em,
                                VerifyEmailHelperInterface $verifyEmailHelper,
                                LoggerInterface $logger)
    {
        $this->em = $em;
        $this->verifyEmailHelper = $verifyEmailHelper;
        $this->logger = $logger;
    }

    /**
     *
     * @Route("/", name="finder.display", methods={"GET","POST"})
     *
     * @param Request $request
     * @param PaginatorInterface $paginator
     * @param FinderService $finderService
     * @return Response
     */
    public function displayFinder(
        Request $request,
        PaginatorInterface $paginator,
        FinderService $finderService) : Response
    {
        $compatiblePlayersPaginated = null;
        $contactPlayerForms = null;

        // Main form for looking for mates
        $form = $this->createForm(FinderType::class);
        $form->handleRequest($request);

        // Secondary form to become a player requester
        $becomePlayerRequesterForm = $this->createForm(
            BecomePlayerRequesterType::class,
            null,
            [
                'action' => $this->generateUrl('finder.becomePlayerRequester')
            ]
        );

        // Third form to revoke player requester authorizations
        $revokePlayerRequesterForm = $this->createForm(
            RevokePlayerRequesterType::class,
            null,
            [
                'action' => $this->generateUrl('finder.revokePlayerRequester')
            ]
        );

        // Main form management (FinderType form) to find mates
        if ($form->isSubmitted() && $form->isValid() || !empty($request->query->get('page')))
        {
            /** @var Player $loggedPlayer */
            $loggedPlayer = $this->getUser();

            // Get compatible players using Finder engine recommendation
            $compatiblePlayers = $finderService->getPlayerRequesterMatchingRankAndShardRegion($loggedPlayer);

            // Relevance calculation for compatible players
            $compatiblePlayersWithRelevance = $finderService->getCompatiblePlayersWithRelevanceCalculation(
                $loggedPlayer, $compatiblePlayers);
            // @TODO: Display below $compatiblePlayersWithRelevance instead of $compatiblePlayers

            // Use pagination to filter compatible players displayed based on page number
            $compatiblePlayersPaginated = $paginator->paginate(
                $compatiblePlayers, // All data to be paginated
                $request->query->getInt('page', 1) // Current page number, 1 by default if no page number set in URL // Number of job per page
            );

            // Generate a map of forms for each compatible player (for contact player feature)
            // Player ID will be key of array values to be used easily in twig side
            $contactPlayerForms = $this->buildContactFormsForEachPlayers(
                $compatiblePlayersPaginated->getItems()
            );
        }

        return $this->render('finder/display.html.twig', [
            'form' => $form->createView(),
            'becomePlayerRequesterForm' => $becomePlayerRequesterForm->createView(),
            'compatiblePlayers' => $compatiblePlayersPaginated,
            'revokePlayerRequesterForm' => $revokePlayerRequesterForm->createView(),
            'contactPlayerForms' => $contactPlayerForms
        ]);
    }

    /**
     * @param iterable<Player> $players
     * @return array<int, FormView> Return an array of form (ContactPlayerType) for each
     * $player provided in input. The array will have form as value and the key of each
     * values will be the corresponding Player ID.
     */
    private function buildContactFormsForEachPlayers(iterable $players): array
    {
        $contactPlayerForms = [];

        /** @var Player $item */
        foreach ($players as $item)
        {
            $customFormName = 'contact_player_'.$item->getId();

            /** @var FormFactory $formFactory */
            $formFactory = $contactForm = $this->get('form.factory');

            $contactForm = $formFactory->createNamed(
                $customFormName,
                ContactPlayerType::class,
                $item,
                [
                    'action' => $this->generateUrl('finder.contactPlayer')
                ]
            );
            $contactPlayerForms[$item->getId()] = $contactForm->createView();
        }

        return $contactPlayerForms;
    }

    /**
     * @Route("/contact-player", name="finder.contactPlayer", methods={"POST"})
     *
     * @param Request $request
     * @param FinderService $finderService
     * @param MailerInterface $mailer
     * @param TranslatorInterface $translator
     * @return Response Return JSON response
     *
     * Contact player requester authorization and redirect to Mate finder page
     *
     * @throws TransportExceptionInterface
     */
    public function contactPlayer(Request $request,
                                  FinderService $finderService,
                                  MailerInterface $mailer,
                                  TranslatorInterface $translator): Response
    {
        // Get custom name form from request - Only one form must be sent at once
        $customFormName = array_keys($request->request->all())[0];

        /** @var FormFactory $formFactory */
        $formFactory = $contactForm = $this->get('form.factory');

        // Create the form with the custom name form
        $form = $formFactory->createNamed(
            $customFormName,
            ContactPlayerType::class
        );

        // Use submit instead of handleRequest due to custom name form
        $form->submit($request->request->get($customFormName));

        if ($form->isSubmitted() && $form->isValid())
        {
            /** @var Player $playerToContact */
            $playerToContact = $form->getData();

            // Get data from database
            $playerToContact = $this->em->getRepository(Player::class)->findOneBy(
                ['id' => $playerToContact->getId()]
            );

            /** @var Player $currentPlayerLogged */
            $currentPlayerLogged = $this->getUser();

            // Ensure not null value
            if($currentPlayerLogged !== null && $playerToContact !== null)
            {
                if(
                    // Ensure the user did not hack the system by changing input form before sending the form
                    $finderService->isRecommendedPlayerConfirmed($currentPlayerLogged, $playerToContact) &&
                    // AND player logged did not already contacted this player requester
                    !$currentPlayerLogged->getContactedPlayerRequesters()->contains($playerToContact))
                {
                    $mailFrom = $this->getParameter('valoperf_mail_from');

                    // Ensure values are none-empty string
                    if(is_string($mailFrom) && !empty($mailFrom)
                        && is_string($playerToContact->getMail())
                        && !empty($playerToContact->getMail()))
                    {
                        // Send the mail to the recommended Player (player requester)
                        $email = new TemplatedEmail();
                        $email->from($mailFrom);
                        $email->to($playerToContact->getMail());
                        $email->subject($translator->trans('mail.contact_player_requester.subject'));
                        $email->htmlTemplate('finder/player_request_email.html.twig');
                        $email->context(['player' => $currentPlayerLogged]);
                        $mailer->send($email);

                        // Save that player logged contacted the player requester
                        $currentPlayerLogged->addContactedPlayerRequesters($playerToContact);
                        $this->em->persist($currentPlayerLogged);
                        $this->em->flush();

                        return $this->json([
                            'status' => 'success',
                            'message' => $translator->trans('json_response.message.done')
                        ]);
                    }else{
                        $this->logger->error('Mail cannot be sent because at least '.
                            'one of these variable is null and/or empty - '.
                            'mailFrom: '.strval($mailFrom).' - '.
                            'playerToContact->mail: '.$playerToContact->getMail());
                    }
                }
            }else{
                $this->logger->error('Mail cannot be sent because at least '.
                    'one of these variable is null - '.
                    'currentPlayerLogged ID: '.strval($currentPlayerLogged).' - '.
                    'playerToContact: '.strval($playerToContact));
            }
        }

        return $this->json([
            'status' => 'error',
            'message' => $translator->trans('json_response.message.error')
        ]);
    }


    /**
     * @Route("/revoke-player-requester", name="finder.revokePlayerRequester", methods={"POST"})
     *
     * @param Request $request
     * @param TranslatorInterface $translator
     * @return Response
     *
     * Revoke player requester authorization and redirect to Mate finder page
     */
    public function revokePlayerRequester(Request $request,
                                          TranslatorInterface $translator): Response
    {
        // Get form sent
        $form = $this->createForm(RevokePlayerRequesterType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            /** @var Player $userLogged */
            $userLogged = $this->getUser();

            $userLogged->setIsPlayerRequester(false);
            $userLogged->setMail(null);
            $userLogged->setHasMailValidated(false);
            $this->em->persist($userLogged);
            $this->em->flush();

            $this->addFlash('success',
                $translator->trans('flash.message.revoke_player_requester.success'));

        }else{ // Invalid form, redirect with error flash message

            $this->addFlash('danger',
                $translator->trans('flash.message.revoke_player_requester.error'));
        }

        return $this->redirectToRoute('finder.display');
    }

    /**
     *
     * @Route("/become-player-requester", name="finder.becomePlayerRequester", methods={"POST"})
     *
     * @param Request $request
     * @param MailerInterface $mailer
     * @param TranslatorInterface $translator
     * @return Response Return JSON response
     * @throws TransportExceptionInterface
     */
    public function becomePlayerRequesterFinder(
        Request $request,
        MailerInterface $mailer,
        TranslatorInterface $translator) : Response
    {
        $becomePlayerRequesterForm = $this->createForm(BecomePlayerRequesterType::class);

        $becomePlayerRequesterForm->handleRequest($request);

        // Check the form is valid and Assert conditions are fullfilled
        if ($becomePlayerRequesterForm->isSubmitted() && $becomePlayerRequesterForm->isValid())
        {
            /** @var PlayerRequester $playerRequester */
            $playerRequester = $becomePlayerRequesterForm->getData();

            /** @var Player $currentUserLogged */
            $currentUserLogged = $this->getUser();

            // Check confirmation mail is same as mail filled
            if($playerRequester->getMail() !== $playerRequester->getMailConfirmation())
            {
                return $this->json([
                    'status' => 'error',
                    'message' => $translator->trans(
                        'json_response.message.mail_confirmation_error'
                    )
                ]);
            }

            // Persist mail for user
            $currentUserLogged->setMail($playerRequester->getMail());
            $currentUserLogged->setHasMailValidated(false);
            $currentUserLogged->setIsPlayerRequester(true);
            $this->em->persist($currentUserLogged);
            $this->em->flush();

            /**
             * Send mail for mail confirmation
             */
            if($currentUserLogged->getMail() !== null)
            {
                $signatureComponents = $this->verifyEmailHelper->generateSignature(
                    'finder.mail_confirmation_route',
                    strval($currentUserLogged->getId()),
                    $currentUserLogged->getMail()
                );

                $mailFrom = $this->getParameter('valoperf_mail_from');

                // Ensure values are none-empty string
                if(is_string($mailFrom) && !empty($mailFrom) &&
                    is_string($currentUserLogged->getMail()) &&
                    !empty($currentUserLogged->getMail()))
                {
                    $email = new TemplatedEmail();
                    $email->from(strval($mailFrom));
                    $email->to($currentUserLogged->getMail());
                    $email->subject($translator->trans('mail.email_verification.subject'));
                    $email->htmlTemplate('finder/confirmation_email.html.twig');
                    $email->context(['signedUrl' => $signatureComponents->getSignedUrl()]);
                    $mailer->send($email);

                    return $this->json([
                        'status' => 'success',
                        'message' => $translator->trans('json_response.message.mail_send_to_be_verified',[
                            '%userMail%' => $currentUserLogged->getMail()
                        ])
                    ]);

                }else{ // Mail cannot be sent
                    $this->logger->error('Mail cannot be sent because at least '.
                        'one of these variable is null and/or empty - '.
                        'mailFrom: '.strval($mailFrom).' - '.
                        'playerToContact->mail: '.$currentUserLogged->getMail());
                }

            }else{ // Mail cannot be sent
                $this->logger->error('Mail cannot be sent to null, getMail() value: '.
                    $currentUserLogged->getMail());
            }

            return $this->json([
                'status' => 'error',
                'message' => $translator->trans('json_response.message.generic_error')
            ]);
        }

        //Form not valid
        return $this->json([
            'status' => 'error',
            'message' => $translator->trans('json_response.message.mail_not_valid')
        ]);
    }

    /**
     * @Route("/verify-mail", name="finder.mail_confirmation_route")
     * @param Request $request
     * @param TranslatorInterface $translator
     * @return Response
     */
    public function verifyUserEmail(Request $request,
                                    TranslatorInterface $translator): Response
    {
        /** @var Player $playerLogged */
        $playerLogged = $this->getUser();

        // Do not get the User's Id or Email Address from the Request object
        try {
            $this->verifyEmailHelper->validateEmailConfirmation(
                $request->getUri(),
                strval($playerLogged->getId()),
                strval($playerLogged->getMail())
            );
        } catch (VerifyEmailExceptionInterface $e) {
            $this->addFlash('danger', $e->getReason());

            return $this->redirectToRoute('finder.display');
        }

        // Mark your user as verified. e.g. switch a User::verified property to true
        $playerLogged->setHasMailValidated(true);
        $this->em->persist($playerLogged);
        $this->em->flush();

        $this->addFlash('success',
            $translator->trans('flash.message.mail_verified.success'));

        return $this->redirectToRoute('finder.display');
    }
}