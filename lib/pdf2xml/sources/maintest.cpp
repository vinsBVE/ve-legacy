#include <stdio.h>
#include <string>
using namespace std;
#include <time.h>
enum {BUFSIZE=1024};
#include "inflate.h"
#include "dynbuffer.h"

// elle doit surement exister dans une lib standart, mais pas trouvé
/************************/
string getfilename(string path)
/************************/
{
	string ret;
	int a,b;
	a=path.find_last_of("\\\0");
	b=path.find_last_of("/\0");//unix style
	a=(a>b)?a:b;
	ret=path.substr(a+1);
	return ret;
}
/************************/
string getfilenamenoext(string path)
/************************/
{
	string ret;
	int a,b;
	a=path.find_last_of("\\\0");
	b=path.find_last_of("/\0");//unix style
	a=(a>b)?a:b;
	ret=path.substr(a+1);
	a=ret.find_last_of(".\0");
	ret=ret.substr(0,a);
	return ret;
}

/************************/
string getpath(string path)
/************************/
{
	string ret;
	int a,b;
	a=path.find_last_of("\\\0");
	b=path.find_last_of("/\0");//unix style
	a=(a>b)?a:b;
	if (a!=string::npos) ret=path.substr(0,a);
	return ret;
}


/************************/
int main(int argc,char **argv)
/************************/
{
	TDynBuffer buf,buf2;
	buf.loadfromfile("deflate.bin");
	buf2=inflate(buf.getptr());
	buf2.savetofile("toto.txt");
/************************************************************************************/	
// build tree NE PAS EFFACER !
/*	TPDFReader pdf;
	if (argc==2)
	{
		if (pdf.openfile(argv[1]))
		{
			pdf.getstructure();
			pdf.setworkingdir(getpath(argv[1]));
			pdf.buildtree();
		}
		else
			printf("echec ouverture fichier %s",argv[1]);
	}
*/
// build tree NE PAS EFFACER !
	return 0;
}
