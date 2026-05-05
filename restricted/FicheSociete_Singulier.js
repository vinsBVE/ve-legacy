function minuscule(langue,champ){
	chaine = champ.value;
	chaine_minus = chaine.toLowerCase();
	champ.value = chaine_minus;
}
function elementValueToUpperCase(champ){ //fonction majuscule existe deja ailleur
	chaine = champ.value;
	chaine_minus = chaine.toUpperCase();
	champ.value = chaine_minus;
}
function copie_sing(langue,champ_pl,champ_sg){
	valeur = champ_sg.value;
	champ_pl.value = valeur;
}
function change_sing(langue,champ_pl,champ_sg){
	var mot_sing ="";
	mot = champ_pl.value;
	taille = mot.length;
	if(langue == "En" || langue == "Fr")
	{
		for(i=0;i<taille-1;i++)
		{
			if(mot.substring(i,i+2) != "s ")
			{
				mot_sing = mot_sing+mot.substring(i,i+1);
			}
		}
		if(mot.substring(i,i+1) != "s")
		{
			mot_sing = mot_sing+mot.substring(i,i+1);
		}
	}
	else if(langue=="Es")
	{
		for(i=0;i<taille-2;i++)
		{
			mot_sing = mot_sing + mot.substring(i,i+1);
			if(mot.substring(i,i+3) == "as ")
			{
				i++;
			}
		}
		if(mot.substring(i,i+2) != "as")
		{
			mot_sing = mot_sing+mot.substring(i,i+2);
		}
		else
		{
			mot_sing = mot_sing+"a";
		}
		mot = mot_sing;
		mot_sing="";
		for(i=0;i<taille-2;i++)
		{
			mot_sing = mot_sing + mot.substring(i,i+1);
			if(mot.substring(i,i+3) == "os ")
			{
				i++;
			}
		}
		if(mot.substring(i,i+2) != "os")
		{
			mot_sing = mot_sing+mot.substring(i,i+2);
		}
		else
		{
			mot_sing = mot_sing+"o";
		}
		
	}
	else if(langue=="It")
	{
		nb_fois = 0;
		for(i=0;i<taille-1;i++)
		{
			if(mot.substring(i,i+2) == "e " && mot.substring(i-1,i+2) != " e " && mot.substring(i-2,i+2) != "ghe " && mot.substring(i-2,i+2) != "ghi " && mot.substring(i-2,i+2) != "che " && mot.substring(i-2,i+2) != "chi ")
			{
				mot_sing = mot_sing + "a";
			}
			else if(mot.substring(i-2,i+2) == "ghe ")
			{
				mot_sing = mot_sing.substring(0,i-(2+nb_fois));
				mot_sing = mot_sing + "ga";
				nb_fois++;
			}
			else if(mot.substring(i-2,i+2) == "ghi ")
			{
				mot_sing = mot_sing.substring(0,i-(2+nb_fois));
				mot_sing = mot_sing + "go";
				nb_fois++;
			}
			else if(mot.substring(i-2,i+2) == "che ")
			{
				mot_sing = mot_sing.substring(0,i-(2+nb_fois));
				mot_sing = mot_sing + "ca";
				nb_fois++;
			}
			else if(mot.substring(i-2,i+2) == "chi ")
			{
				mot_sing = mot_sing.substring(0,i-(2+nb_fois));
				mot_sing = mot_sing + "co";
				nb_fois++;
			}
			else if(mot.substring(i,i+2) == "i " && (mot.substring(i-2,i+1) != " di" || mot.substring(i-1,i+1) != "di"))
			{
				mot_sing = mot_sing + "o";
			}
			else
			{
				mot_sing = mot_sing + mot.substring(i,i+1);
			}			  
		}
		if(mot.substring(i,i+1) == "e" && mot.substring(i-1,i+1) != " e" && mot.substring(i-2,i+1) != "ghe" && mot.substring(i-2,i+1) != "ghi" && mot.substring(i-2,i+1) != "che" && mot.substring(i-2,i+1) != "chi")
		{
			mot_sing = mot_sing + "a";
		}
		else if(mot.substring(i-2,i+1) == "ghe")
		{
			mot_sing = mot_sing.substring(0,i-(2+nb_fois));
			mot_sing = mot_sing + "ga";
			nb_fois++;
		}
		else if(mot.substring(i-2,i+1) == "ghi")
		{
			mot_sing = mot_sing.substring(0,i-(2+nb_fois));
			mot_sing = mot_sing + "go";
			nb_fois++;
		}
		else if(mot.substring(i-2,i+1) == "che")
		{
			mot_sing = mot_sing.substring(0,i-(2+nb_fois));
			mot_sing = mot_sing + "ca";
			nb_fois++;
		}
		else if(mot.substring(i-2,i+1) == "chi")
		{
			mot_sing = mot_sing.substring(0,i-(2+nb_fois));
			mot_sing = mot_sing + "co";
			nb_fois++;
		}
		else if(mot.substring(i,i+1) == "i" && (mot.substring(i-2,i+1) != " di" || mot.substring(i-1,i+1) != "di"))
		{
			mot_sing = mot_sing + "o";
		}
		else
		{
			mot_sing = mot_sing + mot.substring(i,i+1);
		} 
	}
	else
	{
		mot_sing = mot;
	}
	champ_sg.value = mot_sing;
}