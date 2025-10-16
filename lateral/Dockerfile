FROM ubuntu:22.04
RUN apt-get update && apt-get install -y openssh-server net-tools iputils-ping && mkdir /var/run/sshd
RUN useradd -m lateral && echo "lateral:lateral123" | chpasswd
EXPOSE 22
CMD ["/usr/sbin/sshd","-D"]
