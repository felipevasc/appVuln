FROM debian:stable-slim
RUN apt-get update && apt-get install -y openssh-server sudo && rm -rf /var/lib/apt/lists/*
RUN useradd -m visitante && echo "visitante:visitante" | chpasswd
RUN mkdir -p /var/run/sshd
COPY id_rsa.pub /home/visitante/.ssh/authorized_keys
RUN chown -R visitante:visitante /home/visitante/.ssh && chmod 700 /home/visitante/.ssh && chmod 600 /home/visitante/.ssh/authorized_keys
EXPOSE 2222
CMD ["/usr/sbin/sshd","-D","-p","2222"]
