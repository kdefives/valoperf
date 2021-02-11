<?php


namespace App\Controller;


use App\Entity\Player;
use App\Form\BecomePlayerRequesterType;
use App\Form\FinderType;
use App\Form\RevokePlayerRequesterType;
use App\Model\PlayerRequester;
use App\Service\FinderService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;

/**
 * Class FinderController
 * @package App\Controller
 *
 * @Route("/mate-finder")
 */
class FinderController extends AbstractController
{
    /** @var EntityManagerInterface $em */
    private $em;

    /** @var VerifyEmailHelperInterface $verifyEmailHelper */
    private $verifyEmailHelper;

    /**
     * FinderController constructor.
     * @param EntityManagerInterface $em
     * @param VerifyEmailHelperInterface $verifyEmailHelper
     */
    public function __construct(EntityManagerInterface $em,
                                VerifyEmailHelperInterface $verifyEmailHelper)
    {
        $this->em = $em;
        $this->verifyEmailHelper = $verifyEmailHelper;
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

        if ($form->isSubmitted() && $form->isValid() || !empty($request->query->get('page')))
        {
            /** @var Player $loggedPlayer */
            $loggedPlayer = $this->getUser();
            $compatiblePlayers = $finderService->getBestPlayerRequesterMatching($loggedPlayer);

            $compatiblePlayersPaginated = $paginator->paginate(
                $compatiblePlayers, // All data to be paginated
                $request->query->getInt('page', 1) // Current page number, 1 by default if no page number set in URL // Number of job per page
            );
        }

        return $this->render('finder/display.html.twig', [
            'form' => $form->createView(),
            'becomePlayerRequesterForm' => $becomePlayerRequesterForm->createView(),
            'compatiblePlayers' => $compatiblePlayersPaginated,
            'revokePlayerRequesterForm' => $revokePlayerRequesterForm->createView()
        ]);
    }

    /**
     * @Route("/revoke-player-requester", name="finder.revokePlayerRequester", methods={"POST"})
     *
     * @param Request $request
     * @return Response
     *
     * Revoke player requester authorization and redirect to Mate finder page
     */
    public function revokePlayerRequester(Request $request): Response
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

            $this->addFlash('success', 'You are no longer a Player Requester.');

        }else{ // Invalid form, redirect with error flash message

            $this->addFlash('danger', 'Error during authorizations revocation. Invalid form.');
        }

        return $this->redirectToRoute('finder.display');
    }

    /**
     *
     * @Route("/become-player-requester", name="finder.becomePlayerRequester", methods={"POST"})
     *
     * @param Request $request
     * @param MailerInterface $mailer
     * @return Response
     * @throws TransportExceptionInterface
     */
    public function becomePlayerRequesterFinder(
        Request $request,
        MailerInterface $mailer) : Response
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
                    'message' => 'Emails below are different, please check confirmaton mail.'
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
            $signatureComponents = $this->verifyEmailHelper->generateSignature(
                'finder.mail_confirmation_route',
                $currentUserLogged->getId(),
                $currentUserLogged->getMail()
            );

            $email = new TemplatedEmail();
            $email->from($this->getParameter('mail_validation_from'));
            $email->to($currentUserLogged->getMail());
            $email->subject('Valoperf.com - Mail verification');
            $email->htmlTemplate('finder/confirmation_email.html.twig');
            $email->context(['signedUrl' => $signatureComponents->getSignedUrl()]);
            $mailer->send($email);

            return $this->json([
                'status' => 'success',
                'message' => 'An e-mail has been sent to '.$currentUserLogged->getMail().
                    '. Please check your mailbox and click on the link inside e-mail
                     in order to verify your mail.'
            ]);
        }

        //Form not valid
        return $this->json([
            'status' => 'error',
            'message' => 'The mail is not a valid email address.'
        ]);
    }

    /**
     * @Route("/verify-mail", name="finder.mail_confirmation_route")
     * @param Request $request
     * @return Response
     */
    public function verifyUserEmail(Request $request): Response
    {
        /** @var Player $playerLogged */
        $playerLogged = $this->getUser();

        // Do not get the User's Id or Email Address from the Request object
        try {
            $this->verifyEmailHelper->validateEmailConfirmation(
                $request->getUri(),
                $playerLogged->getId(),
                $playerLogged->getMail()
            );
        } catch (VerifyEmailExceptionInterface $e) {
            $this->addFlash('danger', $e->getReason());

            return $this->redirectToRoute('finder.display');
        }

        // Mark your user as verified. e.g. switch a User::verified property to true
        $playerLogged->setHasMailValidated(true);
        $this->em->persist($playerLogged);
        $this->em->flush();

        $this->addFlash('success', 'Your e-mail address has been verified.');

        return $this->redirectToRoute('finder.display');
    }
}