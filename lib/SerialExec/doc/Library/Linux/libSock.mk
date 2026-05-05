#Library name
LIBNAME := libSock.so
LIBDIR := /usr/lib
#library version
MAJOR := 1
MINOR := 0
PATCH := 0 

CXX := g++
CXXFLAGS := -fPIC
OBJ := ../Sources/SKlib.o ../Sources/SKmain.o ../Sources/Tools.o

all: clear $(LIBNAME).$(MAJOR).$(MINOR).$(PATCH)

clear:
	clear

$(LIBNAME).$(MAJOR).$(MINOR).$(PATCH): $(OBJ)
	@echo Building $@ ...
	$(CXX) $(CXXFLAGS) -shared -Wl,-soname,$(LIBNAME).$(MAJOR)  -o $(LIBNAME).$(MAJOR).$(MINOR).$(PATCH)\
	$(OBJ) -lrt -lpthread -ldl
	/sbin/ldconfig -n .
	ln -sf $(LIBNAME).$(MAJOR).$(MINOR).$(PATCH) $(LIBNAME).$(MAJOR)
	ln -sf $(LIBNAME).$(MAJOR) $(LIBNAME)

SKlib.o: ../Sources/SKlib.cpp 

SKmain.o: ../Sources/SKmain.cpp

Tools.o: ../Sources/Tools.cpp


install:
	@echo Installer dans $(LIBDIR)
	cp -fd $(LIBNAME)* $(LIBDIR)
	rm -f -r -d ./Include
	mkdir ./Include
	cp ../Sources/LIBsock.h ./Include
	cp ../Sources/SKdef.h ./Include


clean:
	@echo "Cleaning libraries, object and binary files"
	rm -f *.o $(LIBNAME)*
