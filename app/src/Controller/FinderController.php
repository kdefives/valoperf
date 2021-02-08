<?php


namespace App\Controller;


use App\Entity\Player;
use App\Form\BecomePlayerRequesterType;
use App\Form\FinderType;
use App\Model\PlayerRequester;
use App\Service\FinderService;
use Doctrine\Common\Collections\ArrayCollection;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class FinderController
 * @package App\Controller
 *
 * @Route("/mate-finder")
 */
class FinderController extends AbstractController
{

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
                'action' => $this->generateUrl('finder.becomePlayerRequest')
            ]
        );

        if ($form->isSubmitted() && $form->isValid() || !empty($request->query->get('page')))
        {
            /** @var Player $loggedPlayer */
            $loggedPlayer = $this->getUser();
            $compatiblePlayers = $finderService->getBestPlayerRequesterMatching($loggedPlayer);

            $compatiblePlayersPaginated = $paginator->paginate(
                $compatiblePlayers, // All data to be paginated
                $request->query->getInt('page', 1), // Current page number, 1 by default if no page number set in URL
                10 // Number of job per page
            );
        }

        return $this->render('finder/display.html.twig', [
            'form' => $form->createView(),
            'becomePlayerRequesterForm' => $becomePlayerRequesterForm->createView(),
            'compatiblePlayers' => $compatiblePlayersPaginated
        ]);
    }

    /**
     * @return ArrayCollection<PlayerRequester>
     */
    private function initPlayerRequesterExampleList(): ArrayCollection
    {
        $list = new ArrayCollection();

        for ($i = 1; $i <= 20; $i++)
        {
            $player = new PlayerRequester();
            $player->setUsername('Player_'.$i);
            $player->setRank('Radiant');
            $player->setRelevance(100-$i);
            $player->setMainAgent1('Omen');
            $player->setMainAgent2('Brimstone');
            $player->setMainAgent3('Raze');

            $list->add($player);
        }

        return $list;
    }

    /**
     *
     * @Route("/become-player-requester", name="finder.becomePlayerRequest", methods={"POST"})
     *
     * @param Request $request
     * @return Response
     */
    public function becomePlayerRequesterFinder(Request $request) : Response
    {
        $becomePlayerRequesterForm = $this->createForm(BecomePlayerRequesterType::class);

        $becomePlayerRequesterForm->handleRequest($request);

        // Check the form is valid and Assert conditions are fullfilled
        if ($becomePlayerRequesterForm->isSubmitted() && $becomePlayerRequesterForm->isValid())
        {
            /**
             * @var PlayerRequester $playerRequester
             */
            $playerRequester = $becomePlayerRequesterForm->getData();

            // Check confirmation mail is same as mail filled
            if($playerRequester->getMail() !== $playerRequester->getMailConfirmation())
            {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Emails below are different, please check confirmaton mail.'
                ]);
            }

            return $this->json([
                'status' => 'success',
                'message' => 'GG! You are now a "Player Requester", other players looking for mates will now be able to contact you!'
            ]);
        }

        //Form not valid
        return $this->json([
            'status' => 'error',
            'message' => 'The mail is not a valid email address.'
        ]);
    }
}