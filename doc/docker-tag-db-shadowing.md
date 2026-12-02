The problem was that the build db image had an image tag which was
the same as the one I was pulling directly from Dockerhub, and so
docker thought that they were the same thing.

So when the build image was starting up (supposedly pulling an image
directly from Dockerhub) it was getting shadowed by the locally-
build db from the last time (which had the same tag) and then
breaking because the passwords etc were different


sha256:5ff708afce8f67022e6a86f9dcfff9fea7eb6410fb3322dcbc3cd33b90332752
 
sha256:466cc540739dc38d9a4b3c4be3d096357235e32ea6a25988b1f780d99f1b3a8a
