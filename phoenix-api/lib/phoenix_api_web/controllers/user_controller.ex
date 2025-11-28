defmodule PhoenixApiWeb.UserController do
  use PhoenixApiWeb, :controller
  alias PhoenixApi.Accounts
  alias PhoenixApiWeb.UserView

  # GET /api/users
  def index(conn, params) do
    users = Accounts.list_users(params)
    conn
    |> put_status(:ok)
    |> put_view(UserView)
    |> render("index.json", users: users)
  end

  # GET /api/users/:id
  def show(conn, %{"id" => id}) do
    case Accounts.get_user(id) do
      nil ->
        conn
        |> put_status(:not_found)
        |> json(%{error: "User not found"})

      user ->
        conn
        |> put_view(UserView)
        |> render("show.json", user: user)
    end
  end

  # POST /api/users
  def create(conn, params) do
    case Accounts.create_user(params) do
      {:ok, user} ->
        conn
        |> put_status(:created)
        |> render(PhoenixApiWeb.UserView, "show.json", user: user)

      {:error, changeset} ->
        conn
        |> put_status(:unprocessable_entity)
        |> render(PhoenixApiWeb.ChangesetView, "error.json", changeset: changeset)
    end
  end

  # PUT /api/users/:id
  def update(conn, %{"id" => id} = params) do
    user = Accounts.get_user!(id)

    user_params = Map.drop(params, ["id"])

    case Accounts.update_user(user, user_params) do
      {:ok, user} ->
        render(conn, PhoenixApiWeb.UserView, "show.json", user: user)

      {:error, changeset} ->
        conn
        |> put_status(:unprocessable_entity)
        |> render(PhoenixApiWeb.ChangesetView, "error.json", changeset: changeset)
    end
  end

  # DELETE /api/users/:id
  def delete(conn, %{"id" => id}) do
    case Accounts.get_user(id) do
      nil ->
        conn
        |> put_status(:not_found)
        |> json(%{error: "User not found"})

      user ->
        with {:ok, _} <- Accounts.delete_user(user) do
          send_resp(conn, :no_content, "")
        end
    end
  end
end
