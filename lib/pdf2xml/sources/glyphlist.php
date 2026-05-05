<?
	header('Content-type: text/plain');
	header('Content-Disposition: attachment; filename="glyphlist.cpp";');
	//conversion du fichier glyphlist.txt venant de http://partners.adobe.com/public/developer/en/opentype/glyphlist.txt
	//ecriture du fichier glyphlist.cpp
	//ajout de http://unicode.org/Public/MAPPINGS/VENDORS/ADOBE/zdingbat.txt
	//encodage de la fonte Zapf Dingbats
	$tab=file("glyphlist.txt");
	$tabzapf=file("zdingbat.txt");
	$replace=array(
	"ff"=>"0066 0066",
	"fi"=>"0066 0069",
	"fl"=>"0066 006C",
	"ffi"=>"0066 0066 0069",
	"ffl"=>"0066 0066 006C"
	);
?>#include "glyphlist.h"

/************************/
void TGlyphList::AddGlyph(TList <glyphelement> *glyphtable,string unicode,string name)
/************************/
{
	glyphelement *gl;
	gl=new glyphelement;
	gl->unicode=unicode;
	gl->glyph=name;
	glyphtable->insert(gl,-1,true);
}

/************************/
TGlyphList::TGlyphList()
/************************/
{
	glyphtable = new TList <glyphelement> [53];
	init_A();
	init_B();
	init_C();
	init_D();
	init_E();
	init_F();
	init_G();
	init_H();
	init_I();
	init_J();
	init_K();
	init_L();
	init_M();
	init_N();
	init_O();
	init_P();
	init_Q();
	init_R();
	init_S();
	init_T();
	init_U();
	init_V();
	init_W();
	init_X();
	init_Y();
	init_Z();
	init_a();
	init_b();
	init_c();
	init_d();
	init_e();
	init_f();
	init_g();
	init_h();
	init_i();
	init_j();
	init_k();
	init_l();
	init_m();
	init_n();
	init_o();
	init_p();
	init_q();
	init_r();
	init_s();
	init_t();
	init_u();
	init_v();
	init_w();
	init_x();
	init_y();
	init_z();
}
<?
	$alpha=array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z","a","b","c","d","e","f","g","h","i","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z");
	foreach($alpha as $num=>$lettre)
	{
?>
/************************/
void TGlyphList::init_<?=$lettre?>()
/************************/
{
<?
		foreach($tab as $line)
		{
			$line=rtrim($line);
			$t=explode('#',$line);
			if ((strlen($t[0])>0)&&(substr($t[0],0,1)==$lettre))
			{
				$t=explode(';',$t[0]);
				if (isset($replace[$t[0]])) $t[1]=$replace[$t[0]];
				echo '	AddGlyph(&(glyphtable['.$num.']),"'.$t[1].'\0","'.$t[0].'\0");'."\r\n";
			}
		}
		foreach($tabzapf as $line)
		{
			$line=rtrim($line);
			$t=explode('#',$line);
			if (isset($t[2])) $t[2]=ltrim($t[2]);
			if ((strlen($t[0])>0)&&($t[2]!='space')&&(substr($t[2],0,1)==$lettre))
			{
				$t2=explode("\t",$t[0]);
				echo '	AddGlyph(&(glyphtable['.$num.']),"'.$t2[0].'\0","'.$t[2].'\0");'."\r\n";
			}
		}
?>
}

<?
	}
?>
/************************/
TGlyphList::~TGlyphList()
/************************/
{
	delete [] glyphtable;
}

/************************/
string TGlyphList::search(string glyphname)
/************************/
{
	string ret;
	glyphelement *gl;
	int a,b,c,d;
	int numtable=-1;
	a=glyphname.c_str()[0];
	if ((a>='A')&&(a<='Z')) numtable=a-'A';
	if ((a>='a')&&(a<='z')) numtable=a-'a'+26;
	if (numtable>=0)
	{
		glyphtable[numtable].gotobegin();
		while(gl=glyphtable[numtable].getnext())
		{
			if(gl->glyph==glyphname)
			{
				b=-1;
				for(a=0;a<gl->unicode.length();a++)
				{
					c=gl->unicode.c_str()[a];
					d=-1;
					if ((c>='0')&&(c<='9')) d=c-'0';
					if ((c>='A')&&(c<='F')) d=c-'A'+10;
					if ((c>='a')&&(c<='f')) d=c-'A'+10;
					if (d>=0)
					{
						if (b>=0)
						{
							b+=d;
							ret+=(char)b;
							b=-1;
						}
						else
							b=d*16;
					}
				}
			}
		}
	}
	return ret;
}
