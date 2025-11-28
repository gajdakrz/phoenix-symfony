import Config

# Enable server if PHX_SERVER is set
if System.get_env("PHX_SERVER") do
  config :phoenix_api, PhoenixApiWeb.Endpoint,
    http: [
      ip: {0, 0, 0, 0},
      port: String.to_integer(System.get_env("PORT") || "4000")
    ],
    secret_key_base: System.fetch_env!("SECRET_KEY_BASE"),
    server: true
end

# Production configuration
if System.get_env("MIX_ENV") == "prod" do
  database_url =
    System.get_env("DATABASE_URL") ||
      raise "DATABASE_URL environment variable is missing"

  maybe_ipv6 = if System.get_env("ECTO_IPV6") in ~w(true 1), do: [:inet6], else: []

  config :phoenix_api, PhoenixApi.Repo,
    url: database_url,
    pool_size: String.to_integer(System.get_env("POOL_SIZE") || "10"),
    socket_options: maybe_ipv6

  secret_key_base =
    System.get_env("SECRET_KEY_BASE") ||
      raise "SECRET_KEY_BASE environment variable is missing"

  host = System.get_env("PHX_HOST") || "localhost"
  port = String.to_integer(System.get_env("PORT") || "4000")

  config :phoenix_api, PhoenixApiWeb.Endpoint,
    url: [host: host, port: port, scheme: "https"],
    http: [ip: {0, 0, 0, 0}, port: port],
    secret_key_base: secret_key_base,
    # Jeśli nie masz frontu w prod, można wyłączyć manifest
    cache_static_manifest: false
end

# Development configuration (optional, can rely on dev.exs)
if System.get_env("MIX_ENV") == "dev" do
  database_url =
    System.get_env("DATABASE_URL") ||
      "ecto://postgres:postgres@db:5432/phoenix_api_dev"

  config :phoenix_api, PhoenixApi.Repo,
    url: database_url,
    pool_size: String.to_integer(System.get_env("POOL_SIZE") || "10")
end

if System.get_env("DOCKER") != "true" do
  config :phoenix_api, PhoenixApiWeb.Endpoint,
    live_reload: [
      patterns: [
        ~r"priv/static/.*(js|css|png|jpeg|jpg|gif|svg)$",
        ~r"priv/gettext/.*(po)$",
        ~r"lib/phoenix_api_web/(live|views)/.*(ex)$",
        ~r"lib/phoenix_api_web/templates/.*(eex)$"
      ]
    ]
end
