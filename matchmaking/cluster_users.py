import pandas as pd
import numpy as np
from sklearn.preprocessing import StandardScaler, MultiLabelBinarizer
from sklearn.cluster import DBSCAN
from sqlalchemy import create_engine, text
import os

DB_URI = os.environ["DATABASE_URL"]  # mysql+pymysql://user:pass@host/db


def fetch_user_data(engine) -> pd.DataFrame:
    query = """
        SELECT u.id, u.age, u.location_lat, u.location_long,
               GROUP_CONCAT(ui.interest_id) AS interest_ids
        FROM users u
        LEFT JOIN user_interests ui ON ui.user_id = u.id
        WHERE u.location_lat IS NOT NULL AND u.location_long IS NOT NULL
        GROUP BY u.id
    """
    df = pd.read_sql(text(query), engine)
    df["interest_ids"] = df["interest_ids"].fillna("").apply(
        lambda s: [int(x) for x in s.split(",")] if s else []
    )
    return df


def build_feature_matrix(df: pd.DataFrame) -> np.ndarray:
    numeric = df[["age", "location_lat", "location_long"]].to_numpy()
    numeric_scaled = StandardScaler().fit_transform(numeric)

    mlb = MultiLabelBinarizer()
    interest_encoded = mlb.fit_transform(df["interest_ids"])

    # Down-weight interests relative to age/location so geography still dominates
    # the neighborhood radius DBSCAN uses — otherwise shared hobbies can outweigh
    # being on opposite sides of a country.
    interest_weight = 0.5
    return np.hstack([numeric_scaled, interest_encoded * interest_weight])


def cluster_users(df: pd.DataFrame, eps: float = 0.8, min_samples: int = 4) -> pd.DataFrame:
    X = build_feature_matrix(df)
    labels = DBSCAN(eps=eps, min_samples=min_samples, metric="euclidean").fit_predict(X)
    df = df.copy()
    df["cluster_id"] = labels  # -1 = noise / unclustered
    return df


def write_clusters_back(df: pd.DataFrame, engine) -> None:
    with engine.begin() as conn:
        for row in df.itertuples():
            conn.execute(
                text("UPDATE users SET cluster_id = :cid WHERE id = :uid"),
                {"cid": int(row.cluster_id), "uid": int(row.id)},
            )


if __name__ == "__main__":
    engine = create_engine(DB_URI)
    users_df = fetch_user_data(engine)
    clustered_df = cluster_users(users_df)
    write_clusters_back(clustered_df, engine)
    print(f"Clustered {len(clustered_df)} users into "
          f"{clustered_df['cluster_id'].nunique()} groups "
          f"({(clustered_df['cluster_id'] == -1).sum()} unclustered).")
