#include <stdio.h>
#include "TFonts.h"

int main(int argc,char **argv)
{
	TFonts font;
	TFonts::TName nom;
	//unsigned char *buf;
	if (font.loadfromfile(argv[1]))
	{
		nom=font.getName();
		printf("nom %s\n",nom.fullName.c_str());
	}
	return 0;
}
