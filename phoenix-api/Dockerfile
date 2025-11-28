FROM elixir:1.17-alpine

# Pakiety systemowe
RUN apk add --no-cache build-base git ncurses-libs openssl nodejs npm

WORKDIR /app

# Hex i Rebar
RUN mix local.hex --force && mix local.rebar --force

# Kopiujemy pliki mix
COPY mix.exs mix.lock ./

# Pobieramy wszystkie deps
RUN mix deps.get
RUN mix deps.compile

# Kopiujemy resztę projektu
COPY . .

# Instalacja esbuild / tailwind do dev
#RUN mix assets.install

ENV MIX_ENV=dev
ENV PORT=4000
ENV PHX_SERVER=true

EXPOSE 4000

CMD ["mix", "phx.server"]
