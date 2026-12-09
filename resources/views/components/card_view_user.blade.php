<x-card_view
:cardviewlogo="$userCard->cardModel->getLogo?->url()"
:cardviewtitle="$userCard->cardModel->title"
:cardviewsubtitle="$userCard->cardModel->subtitle"
:cardviewpp="$userCard->user->profilePicture?->url() ?? ''"
:cardviewusername="$userCard->user->nom . ' ' . $userCard->user->prenom"
:cardviewcouleur1="$userCard->cardModel->color_1"
:cardviewcouleur2="$userCard->cardModel->color_2"
:cardviewtextcouleur1="$userCard->cardModel->font_color_1"
:cardviewtextcouleur2="$userCard->cardModel->font_color_2"
:cardviewbackground="$userCard->cardModel->getBackGround?->url()"
/>
