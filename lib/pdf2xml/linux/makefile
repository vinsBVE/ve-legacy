#auto makefile par jack3d

pdf2xml: main.o pdf.o template.o inflate.o dynbuffer.o circbuffer.o bmp.o matrice.o phXPNG.o utf8.o glyphlist.o encodingtable.o LZWDecode.o
	g++ main.o pdf.o template.o inflate.o dynbuffer.o circbuffer.o bmp.o matrice.o phXPNG.o utf8.o glyphlist.o encodingtable.o LZWDecode.o -o pdf2xml

main.o: ../sources/main.cpp ../sources/pdf.h ../sources/template.h 
	g++ -c ../sources/main.cpp

pdf.o: ../sources/pdf.cpp ../sources/pdf.h ../sources/linkedlist.h ../sources/inflate.h ../sources/dynbuffer.h ../sources/circbuffer.h 
	g++ -c ../sources/pdf.cpp

template.o: ../sources/template.cpp ../sources/template.h ../sources/linkedlist.h 
	g++ -c ../sources/template.cpp

inflate.o: ../sources/inflate.cpp ../sources/inflate.h ../sources/dynbuffer.h 
	g++ -c ../sources/inflate.cpp

LZWDecode.o: ../sources/LZWDecode.cpp ../sources/LZWDecode.h 
	g++ -c ../sources/LZWDecode.cpp

dynbuffer.o: ../sources/dynbuffer.cpp ../sources/dynbuffer.h 
	g++ -c ../sources/dynbuffer.cpp

circbuffer.o: ../sources/circbuffer.cpp ../sources/circbuffer.h 
	g++ -c ../sources/circbuffer.cpp

utf8.o: ../sources/utf8.cpp ../sources/utf8.h
	g++ -c ../sources/utf8.cpp

phXPNG.o: ../sources/phXPNG.cpp ../sources/phXPNG.h
	g++ -c ../sources/phXPNG.cpp

matrice.o: ../sources/matrice.cpp ../sources/matrice.h
	g++ -c ../sources/matrice.cpp

bmp.o: ../sources/bmp.cpp ../sources/bmp.h
	g++ -c ../sources/bmp.cpp
	
glyphlist.o: ../sources/glyphlist.cpp ../sources/glyphlist.h ../sources/linkedlist.h
	g++ -c ../sources/glyphlist.cpp

encodingtable.o: ../sources/encodingtable.cpp ../sources/encodingtable.h
	g++ -c ../sources/encodingtable.cpp

LZWDecode.o: ../sources/LZWDecode.cpp ../sources/LZWDecode.h ../sources/dynbuffer.h 
	g++ -c ../sources/LZWDecode.cpp

test: maintest.o pdf.o template.o inflate.o dynbuffer.o circbuffer.o bmp.o matrice.o phXPNG.o utf8.o
	g++ maintest.o pdf.o template.o inflate.o dynbuffer.o circbuffer.o bmp.o matrice.o phXPNG.o utf8.o -o pdftest

maintest.o: ../sources/maintest.cpp
	g++ -c ../sources/maintest.cpp
