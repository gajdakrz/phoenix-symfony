defmodule PhoenixApi.Accounts do
  import Ecto.Query, warn: false
  alias PhoenixApi.Repo
  alias PhoenixApi.Accounts.User

  # Lista użytkowników z filtrowaniem i sortowaniem
  def list_users(params \\ %{}) do
    User
    |> filter_users(params)
    |> sort_users(params)
    |> Repo.all()
  end

  defp filter_users(query, params) do
    query
    |> maybe_filter(:first_name, params["first_name"])
    |> maybe_filter(:last_name, params["last_name"])
    |> maybe_filter(:gender, params["gender"])
    |> maybe_filter_date_range(:birthdate, params["birthdate_from"], params["birthdate_to"])
  end

  defp maybe_filter(query, _field, nil), do: query
  defp maybe_filter(query, field, value), do: from(u in query, where: ilike(field(u, ^field), ^"%#{value}%"))

  defp maybe_filter_date_range(query, _field, nil, nil), do: query
  defp maybe_filter_date_range(query, field, from, to) do
    query
    |> maybe_filter_date_from(field, from)
    |> maybe_filter_date_to(field, to)
  end

  defp maybe_filter_date_from(query, _field, nil), do: query
  defp maybe_filter_date_from(query, field, from), do: from(u in query, where: field(u, ^field) >= ^Date.from_iso8601!(from))

  defp maybe_filter_date_to(query, _field, nil), do: query
  defp maybe_filter_date_to(query, field, to), do: from(u in query, where: field(u, ^field) <= ^Date.from_iso8601!(to))

  defp sort_users(query, %{"sort_by" => sort_by, "sort_order" => sort_order}) when sort_by in ~w(first_name last_name birthdate gender) do
    order = if sort_order == "desc", do: :desc, else: :asc
    from(u in query, order_by: [{^order, field(u, ^String.to_existing_atom(sort_by))}])
  end
  defp sort_users(query, _), do: query

  # Pobranie użytkownika, zwraca nil jeśli brak
  def get_user(id) do
    Repo.get(User, id)
  end

  # Pobranie pojedynczego użytkownika
  def get_user!(id), do: Repo.get(User, id)

  # Tworzenie użytkownika
  def create_user(attrs \\ %{}) do
    %User{}
    |> User.changeset(attrs)
    |> Repo.insert()
  end

  # Aktualizacja użytkownika
  def update_user(%User{} = user, attrs) do
    user
    |> User.changeset(attrs)
    |> Repo.update()
  end

  # Usunięcie użytkownika
  def delete_user(%User{} = user) do
    Repo.delete(user)
  end

  # Generowanie changeset dla formularzy
  def change_user(%User{} = user, attrs \\ %{}) do
    User.changeset(user, attrs)
  end
end
